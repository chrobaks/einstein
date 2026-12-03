<?php

declare(strict_types=1);

use backend\Service\PuzzleVariantGenerator;

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Run this generator from the command line: php backend/bin/generate_puzzle_variants.php');
}

require_once __DIR__ . '/../Service/PuzzleVariantGenerator.php';
$generateData = require __DIR__ . '/../data/generate/GenerateData.php';

$generator = new PuzzleVariantGenerator($generateData);
$variants = $generator->createPuzzleVariants(['nationalities']);

$files = [
    __DIR__ . '/../data/puzzle/PuzzleVariants.php' => $variants['puzzleVariants'],
    __DIR__ . '/../data/solution/SolutionData.php' => $variants['solutionVariants'],
];

$exportPhpArray = static function (array $array, int $depth = 0) use (&$exportPhpArray): string {
    if ($array === []) {
        return '[]';
    }

    $indent = str_repeat('    ', $depth);
    $childIndent = str_repeat('    ', $depth + 1);
    $items = [];

    foreach ($array as $key => $value) {
        $exportedValue = is_array($value)
            ? $exportPhpArray($value, $depth + 1)
            : var_export($value, true);

        $items[] = sprintf('%s%s => %s', $childIndent, var_export($key, true), $exportedValue);
    }

    return "[\n" . implode(",\n", $items) . "\n" . $indent . ']';
};

foreach ($files as $filePath => $categoryVariants) {
    $phpFile = sprintf(
        "<?php\n\ndeclare(strict_types=1);\n\nreturn %s;\n",
        $exportPhpArray(['variants' => $categoryVariants]),
    );

    if (file_put_contents($filePath, $phpFile, LOCK_EX) === false) {
        throw new RuntimeException(sprintf('Could not write generated variants to "%s".', $filePath));
    }
}

echo sprintf('Generated and wrote %d variants to both data files.', count($variants['puzzleVariants']));
