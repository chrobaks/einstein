<?php

namespace backend\Service;

final class PuzzleVariantGenerator
{
    private array $generateData;
    private int $numberOfVariants;
    private bool $shuffleClueOrder;

    public function __construct(array $generateData, int $numberOfVariants, bool $shuffleClueOrder = false)
    {
        $this->generateData = $generateData;
        $this->numberOfVariants = $numberOfVariants;
        $this->shuffleClueOrder = $shuffleClueOrder;
    }

    public function createPuzzleVariants ():void
    {
        $allPuzzleVariants   = [];
        $allSolutionVariants = [];
        $seenSignatures      = [];
        $defaultBuilt = $this->buildVariant($this->getIdentityMap());
        $allPuzzleVariants['default']   = $defaultBuilt['puzzle'];
        $allSolutionVariants['default'] = $defaultBuilt['solution'];
        $seenSignatures[json_encode($defaultBuilt['solution'])] = true;

        $count = 1;

        while ($count <= $this->numberOfVariants) {
            $randomMap = [
                'nationalities' => $this->createCategoryMapping(array_keys($this->generateData['dictionary']['nationalities'])),
                'colors'        => $this->createCategoryMapping(array_keys($this->generateData['dictionary']['colors'])),
                'animals'       => array_merge($this->createCategoryMapping(array_keys($this->generateData['dictionary']['animals'])), ['fisch' => 'fisch']),
                'drinks'        => $this->createCategoryMapping(array_keys($this->generateData['dictionary']['drinks'])),
                'sports'        => $this->createCategoryMapping(array_keys($this->generateData['dictionary']['sports'])),
            ];

            $built     = $this->buildVariant($randomMap);
            $signature = json_encode($built['solution']);

            // Sicherstellen, dass keine Variante doppelt vorkommt
            if (isset($seenSignatures[$signature])) {
                continue;
            }

            $seenSignatures[$signature] = true;
            $variantId = sprintf('v_%03d', $count);

            $allPuzzleVariants[$variantId]   = $built['puzzle'];
            $allSolutionVariants[$variantId] = $built['solution'];
            $count++;
        }
    }

    public function setShuffleClueOrder (bool $shuffleClueOrder): void
    {
        $this->shuffleClueOrder = $shuffleClueOrder;
    }

    private function getIdentityMap () : array
    {
        return  [
            'nationalities' => array_combine(array_keys($this->generateData['dictionary']['nationalities']), array_keys($this->generateData['dictionary']['nationalities'])),
            'colors'        => array_combine(array_keys($this->generateData['dictionary']['colors']), array_keys($this->generateData['dictionary']['colors'])),
            'animals'       => array_merge(array_combine(array_keys($this->generateData['dictionary']['animals']), array_keys($this->generateData['dictionary']['animals'])), ['fisch' => 'fisch']),
            'drinks'        => array_combine(array_keys($this->generateData['dictionary']['drinks']), array_keys($this->generateData['dictionary']['drinks'])),
            'sports'        => array_combine(array_keys($this->generateData['dictionary']['sports']), array_keys($this->generateData['dictionary']['sports'])),
        ];
    }

    private function buildVariant (array $map)
    {
        $newSolution = array_map(function ($items) use ($map) {
            return [
                $map['nationalities'][$items[0]],
                $map['colors'][$items[1]],
                $map['animals'][$items[2]],
                $map['drinks'][$items[3]],
                $map['sports'][$items[4]],
            ];
        }, $this->generateData['baseSolution']);

        $cluesDe = $this->getLangClues('de', $this->generateData['dictionary'], $map);
        $cluesEn = $this->getLangClues('en', $this->generateData['dictionary'], $map);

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

    private function createCategoryMapping(array $keys): array
    {
        $shuffled = $keys;
        shuffle($shuffled);
        return array_combine($keys, $shuffled);
    }
}
