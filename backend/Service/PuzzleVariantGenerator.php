<?php

declare(strict_types=1);

namespace backend\Service;

final class PuzzleVariantGenerator
{
    private array $masterData;
    private array $variantSettings;
    private bool $shuffleClueOrder;

    public function __construct(array $generateData, bool $shuffleClueOrder = false)
    {
        $this->masterData = $generateData['masterData'] ?? [];
        $this->variantSettings = $generateData['variantSettings'] ?? [];
        $this->shuffleClueOrder = $shuffleClueOrder;
    }

    /**
     * Create every non-identity variant for the selected categories.
     *
     * Each requested category is shifted through all its available values.
     * All combinations of shifts are created when multiple categories are
     * selected. Non-selected categories retain their original values.
     *
     * @param string[] $categories Category keys, such as "nationalities".
     * @return array{puzzleVariants: array, solutionVariants: array}
     */
    public function createPuzzleVariants(array $categories): array
    {
        $this->validateMasterData();
        $this->validateCategories($categories);

        $puzzleVariants = [];
        $solutionVariants = [];

        $variantMaps = $this->getVariantMaps($categories);
        $variantNumber = 1;

        foreach ($variantMaps as $map) {
            $built = $this->buildVariant($map);
            $variantId = sprintf('variant_%03d', $variantNumber++);
            $puzzleVariants[$variantId] = $built['puzzle'];
            $solutionVariants[$variantId] = $built['solution'];
        }

        return [
            'puzzleVariants' => $puzzleVariants,
            'solutionVariants' => $solutionVariants,
        ];
    }

    public function setShuffleClueOrder (bool $shuffleClueOrder): void
    {
        $this->shuffleClueOrder = $shuffleClueOrder;
    }

    private function getIdentityMap(): array
    {
        $map = [];

        foreach ($this->variantSettings['categories'] as $category => $settings) {
            $items = array_keys($this->masterData['dictionary'][$category]);
            $map[$category] = array_combine($items, $items);

            foreach ($settings['fixedItems'] ?? [] as $fixedItem) {
                $map[$category][$fixedItem] = $fixedItem;
            }
        }

        return $map;
    }

    private function getVariantMaps(array $categories): array
    {
        if ($categories === []) {
            return [];
        }

        $maps = [$this->getIdentityMap()];

        foreach ($categories as $category) {
            $items = array_keys($this->masterData['dictionary'][$category]);
            $categoryMappings = $this->createCategoryMappings($items);

            foreach ($this->variantSettings['categories'][$category]['fixedItems'] ?? [] as $fixedItem) {
                foreach ($categoryMappings as &$mapping) {
                    $mapping[$fixedItem] = $fixedItem;
                }
                unset($mapping);
            }

            $expandedMaps = [];
            foreach ($maps as $map) {
                foreach ($categoryMappings as $categoryMapping) {
                    $variantMap = $map;
                    $variantMap[$category] = $categoryMapping;
                    $expandedMaps[] = $variantMap;
                }
            }
            $maps = $expandedMaps;
        }

        return $maps;
    }

    private function buildVariant(array $map): array
    {
        $newSolution = [];
        foreach ($this->masterData['baseSolution'] as $house => $items) {
            foreach ($this->variantSettings['categories'] as $category => $settings) {
                $index = $settings['solutionIndex'];
                $items[$index] = $map[$category][$items[$index]] ?? $items[$index];
            }
            $newSolution[$house] = array_values($items);
        }

        $cluesDe = $this->getLangClues('de', $this->masterData['dictionary'], $map);
        $cluesEn = $this->getLangClues('en', $this->masterData['dictionary'], $map);

        if ($this->shuffleClueOrder) {
            $cluesDe = $this->getShuffleLangClues($cluesDe);
            $cluesEn = $this->getShuffleLangClues($cluesEn);
        }

        return [
            'puzzle'   => $this->getPuzzleData($cluesDe, $cluesEn),
            'solution' => $newSolution,
        ];
    }

    private function getShuffleLangClues(array $clues): array
    {
        $indices = range(0, 14);
        shuffle($indices);

        return array_map(fn($i) => $clues[$i], $indices);
    }

    private function getLangClues(string $lang, array $dict, array $map): array
    {
        if (!in_array($lang, ['de', 'en'], true)) {
            throw new \InvalidArgumentException(sprintf('Unsupported clue language: %s', $lang));
        }

        $nat   = fn(string $k) => $dict['nationalities'][$map['nationalities'][$k]];
        $col   = fn(string $k, string $form) => $dict['colors'][$map['colors'][$k]][$lang][$form];
        $ani   = fn(string $k) => $dict['animals'][$map['animals'][$k]];
        $drk   = fn(string $k) => $dict['drinks'][$map['drinks'][$k]];
        $spt   = fn(string $k) => $dict['sports'][$map['sports'][$k]];

        $terms = [
            'englishman' => $nat('england')[$lang],
            'italian' => $nat('italien')[$lang],
            'dane' => $nat('daenemark')[$lang],
            'norwegian' => $nat('norwegen')[$lang],
            'german' => $nat('deutschland')[$lang],
            'redDative' => $col('rot', 'dative'),
            'greenNominative' => $col('gruen', 'nominative'),
            'greenGenitive' => $col('gruen', 'genitive'),
            'whiteDative' => $col('weiss', 'dative'),
            'yellowGenitive' => $col('gelb', 'genitive'),
            'blueDative' => $col('blau', 'dative'),
            'dogAccusative' => $ani('hund')[$lang . '_akk'],
            'birdAccusative' => $ani('vogel')[$lang . '_akk'],
            'catAccusative' => $ani('katze')[$lang . '_akk'],
            'horseAccusative' => $ani('pferd')[$lang . '_akk'],
            'wine' => $drk('wein')[$lang],
            'coffee' => $drk('kaffe')[$lang],
            'milk' => $drk('milch')[$lang],
            'beer' => $drk('bier')[$lang],
            'water' => $drk('wasser')[$lang],
            'wrestlingRelative' => $spt('ringen')[$lang . '_rel'],
            'runningPredicate' => $spt('laufen')[$lang . '_pred'],
            'runnerDative' => $spt('laufen')[$lang . '_dat'],
            'footballPlayer' => $spt('fussball')[$lang . '_nom'],
            'rowingFan' => $spt('rudern')[$lang . '_nom'],
            'gymnasticsVerb' => $spt('turnen')[$lang . '_verb'],
        ];
        $terms = array_combine(
            array_map(static fn(string $key): string => '{' . $key . '}', array_keys($terms)),
            array_values($terms),
        );

        $clueTemplates = [
            'de' => [
                '{englishman} lebt im {redDative} Haus.',
                '{italian} hält {dogAccusative}.',
                '{dane} trinkt gerne {wine}.',
                'Das {greenNominative} Haus steht links vom {whiteDative} Haus.',
                'Der Besitzer des {greenGenitive} Hauses trinkt {coffee}.',
                '{wrestlingRelative}, hält {birdAccusative}.',
                'Der Mann, der im mittleren Haus wohnt, trinkt {milk}.',
                'Der Besitzer des {yellowGenitive} Hauses {runningPredicate}.',
                '{norwegian} wohnt im ersten Haus.',
                '{footballPlayer} wohnt neben dem, der {catAccusative} hält.',
                'Der Mann, der {horseAccusative} hält, wohnt neben {runnerDative}.',
                '{rowingFan} trinkt gerne {beer}.',
                '{norwegian} wohnt neben dem {blueDative} Haus.',
                '{german} {gymnasticsVerb}.',
                '{footballPlayer} hat einen Nachbarn, der {water} trinkt.',
            ],
            'en' => [
                '{englishman} lives in the {redDative} house.',
                '{italian} keeps {dogAccusative}.',
                '{dane} likes to drink {wine}.',
                'The {greenNominative} house is to the left of the {whiteDative} house.',
                'The owner of the {greenGenitive} house drinks {coffee}.',
                '{wrestlingRelative} keeps {birdAccusative}.',
                'The man in the middle house drinks {milk}.',
                'The owner of the {yellowGenitive} house {runningPredicate}.',
                '{norwegian} lives in the first house.',
                '{footballPlayer} lives next to the person who keeps {catAccusative}.',
                'The man who keeps {horseAccusative} lives next to {runnerDative}.',
                '{rowingFan} likes to drink {beer}.',
                '{norwegian} lives next to the {blueDative} house.',
                '{german} {gymnasticsVerb}.',
                '{footballPlayer} has a neighbour who drinks {water}.',
            ],
        ];

        return array_map(
            static fn(string $template): string => strtr($template, $terms),
            $clueTemplates[$lang],
        );
    }

    private function getPuzzleData (array $cluesDe, array $cluesEn): array
    {
        return [
            'de' => [
                'game' => [
                    'clues' => [
                        'group1' => ['title' => 'Tipp 1', 'items' => array_slice($cluesDe, 0, 5)],
                        'group2' => ['title' => 'Tipp 2', 'items' => array_slice($cluesDe, 5, 5)],
                        'group3' => ['title' => 'Tipp 3', 'items' => array_slice($cluesDe, 10, 5)],
                    ],
                ],
            ],
            'en' => [
                'game' => [
                    'clues' => [
                        'group1' => ['title' => 'Clue group 1', 'items' => array_slice($cluesEn, 0, 5)],
                        'group2' => ['title' => 'Clue group 2', 'items' => array_slice($cluesEn, 5, 5)],
                        'group3' => ['title' => 'Clue group 3', 'items' => array_slice($cluesEn, 10, 5)],
                    ],
                ],
            ],
        ];
    }

    private function createCategoryMappings(array $keys): array
    {
        $mappings = [];

        foreach ($this->getPermutations($keys) as $permutation) {
            $mappings[] = array_combine($keys, $permutation);
        }

        return $mappings;
    }

    private function getPermutations(array $items): array
    {
        if (count($items) <= 1) {
            return [$items];
        }

        $permutations = [];
        foreach ($items as $index => $item) {
            $remainingItems = $items;
            unset($remainingItems[$index]);

            foreach ($this->getPermutations(array_values($remainingItems)) as $permutation) {
                array_unshift($permutation, $item);
                $permutations[] = $permutation;
            }
        }

        return $permutations;
    }

    private function validateMasterData(): void
    {
        if (!isset($this->masterData['baseSolution']) || !is_array($this->masterData['baseSolution']) || $this->masterData['baseSolution'] === []) {
            throw new \InvalidArgumentException('Generate data must contain a non-empty base solution.');
        }

        if (!isset($this->masterData['dictionary']) || !is_array($this->masterData['dictionary'])) {
            throw new \InvalidArgumentException('Generate data must contain a dictionary.');
        }

        if (!isset($this->variantSettings['categories']) || !is_array($this->variantSettings['categories'])) {
            throw new \InvalidArgumentException('Variant settings must define available categories.');
        }

        foreach ($this->variantSettings['categories'] as $category => $settings) {
            if (!is_array($settings)) {
                throw new \InvalidArgumentException(sprintf('Variant settings for category "%s" must be an array.', $category));
            }

            $categoryData = $this->masterData['dictionary'][$category] ?? null;
            if (!is_array($categoryData) || $categoryData === []) {
                throw new \InvalidArgumentException(sprintf('No master data is available for category "%s".', $category));
            }

            $index = $settings['solutionIndex'] ?? null;
            $fixedItems = $settings['fixedItems'] ?? [];
            foreach ($this->masterData['baseSolution'] as $house => $items) {
                $item = is_int($index) ? ($items[$index] ?? null) : null;
                if (!is_string($item) || (!array_key_exists($item, $categoryData) && !in_array($item, $fixedItems, true))) {
                    throw new \InvalidArgumentException(sprintf(
                        'Master data for category "%s" is incomplete in "%s".',
                        $category,
                        (string) $house,
                    ));
                }
            }
        }
    }

    private function validateCategories(array $categories): void
    {
        foreach ($categories as $category) {
            if (!is_string($category) || !isset($this->variantSettings['categories'][$category])) {
                throw new \InvalidArgumentException(sprintf('Unsupported variant category "%s".', (string) $category));
            }
        }
    }
}
