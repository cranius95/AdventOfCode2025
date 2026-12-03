<?php

$task_data = file(".../2026/Day2Input");
$forest_matrix = array_map('str_split', explode("\n", trim($task_data)));

$straight_squares = 0;
$rotated_squares = 0;

$rows = count($forest_matrix);

for ($i = 0; $i < $rows; $i++) {
    $cols = count($forest_matrix[$i]);
    for ($j = 0; $j < $cols; $j++) {
        $step = 1;

        while ($step < $cols - $j && $step < $rows - $i) {
            // Straight squares (axis-aligned)
            if (
                $forest_matrix[$i][$j] === '#' &&
                $forest_matrix[$i][$j + $step] === '#' &&
                $forest_matrix[$i + $step][$j] === '#' &&
                $forest_matrix[$i + $step][$j + $step] === '#'
            ) {
                $straight_squares++;
            }

            // Rotated squares
            $r = 1;
            while ($r < $step) {
                if (
                    $forest_matrix[$i][$j + $r] === '#' &&
                    $forest_matrix[$i + $r][$j + $step] === '#' &&
                    $forest_matrix[$i + $step - $r][$j] === '#' &&
                    $forest_matrix[$i + $step][$j + $step - $r] === '#'
                ) {
                    $rotated_squares++;
                }
                $r++;
            }
            $step++;
        }
    }
}

echo "Part 1: " . $straight_squares . PHP_EOL;
echo "Part 2: " . ($straight_squares + $rotated_squares) . PHP_EOL;