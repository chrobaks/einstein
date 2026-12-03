<?php

declare(strict_types=1);

return [
    // The index identifies the category's position in each house's solution row.
    'categories' => [
        'nationalities' => ['solutionIndex' => 0],
        'colors' => ['solutionIndex' => 1],
        'animals' => ['solutionIndex' => 2, 'fixedItems' => ['fisch']],
        'drinks' => ['solutionIndex' => 3],
        'sports' => ['solutionIndex' => 4],
    ],
];
