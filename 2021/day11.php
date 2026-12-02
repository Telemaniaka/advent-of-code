<?php

$input = file("day11-input.txt");
//$input = file("day11-example.txt");

$octopusGrid = parseInput($input);
printGrid($octopusGrid);

$flashing = [];
$flashCounter1 = 0;

for ($step = 1; $step <=100; $step++) {
    step();
//    printGrid($octopusGrid);
}

$part1Answer = $flashCounter1;

// resetBoard
$octopusGrid = parseInput($input);
$part2Answer = 0;
while(!checkIfAllFlash())
{
    step();
    $part2Answer++;
}

echo PHP_EOL;

echo "Part1: " . $part1Answer;
echo PHP_EOL;

echo "Part2: " . $part2Answer;
echo PHP_EOL;







function step(): void
{
    global $octopusGrid, $flashCounter1, $flashing;
    $flashing = [];
    for ($row = 0; $row < 10; $row++) {
        for ($col = 0; $col < 10; $col++) {
            $octopusGrid[$row][$col]++;
            if ($octopusGrid[$row][$col] > 9) {
                $flashing[] = [$row, $col];
            }
        }
    }

    while ($toFlash = array_shift($flashing)) {
        flash($toFlash);
//        print_r($flashing);
    }
}

function flash($coords) {
    global $octopusGrid, $flashing, $flashCounter1;

    list($row, $col) = $coords;

    if ($octopusGrid[$row][$col] == 0) {
        return;
    }


    for ($i = $row-1; $i <= $row+1; $i++) {
        for ($p = $col-1; $p <= $col+1; $p++) {
            if (!isset($octopusGrid[$i][$p])) {
                continue;
            }

            if ($i == $row AND $p == $col) {
                $octopusGrid[$i][$p] = 0;
                $flashCounter1++;
                continue;
            }
            
            if ($octopusGrid[$i][$p] == 0) {
                continue;
            }

            $octopusGrid[$i][$p]++;
            if ($octopusGrid[$i][$p] > 9) {
                $flashing[] = [$i, $p];
                //echo "[{$row}, {$col}][{$i}, {$p}]". PHP_EOL;
                //printGrid($octopusGrid);

            }
        }
    }
}

function checkIfAllFlash(): bool
{
    global $octopusGrid;
    for ($row = 0; $row < 10; $row++) {
        for ($col = 0; $col < 10; $col++) {
            if($octopusGrid[$row][$col] > 0) {
                return false;
            }
        }
    }
    return true;
}

function parseInput($input): array
{
    foreach ($input as $key=>$line) {
        $input[$key] = str_split(trim($line));
    }
    return $input;
}


function printGrid($grid)
{
    for ($row = 0; $row < 10; $row++) {
        for ($col = 0; $col < 10; $col++) {
            echo $grid[$row][$col]. " ";
        }
        echo PHP_EOL;
    }
    echo PHP_EOL;
    echo PHP_EOL;
}