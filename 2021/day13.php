<?php

$input = file("day13-input.txt");
//$input = file("day13-example.txt");

list($canvas, $instructions,) = parseInput($input);


foreach ($instructions as $instruction) {
    switch ($instruction[0]) {
        case 'x':
            foldX($canvas, $instruction[1]);
            break;
        case 'y':
            foldY($canvas, $instruction[1]);
            break;
    }
}

printCanvas($canvas);
echo '----------------' . PHP_EOL;


/*
foldX($canvas, 5);
printCanvas($canvas);
echo PHP_EOL;
*/

echo "Part1: " . countDots($canvas);
echo PHP_EOL;


function foldX(&$canvas, $foldPoint): void
{
    $sizeX = $canvas['size']['x'];

    foreach ($canvas['data'] as $y => $row) {
        for ($i = 1; $i <= $sizeX - $foldPoint; $i++) {
            if (empty($row[$foldPoint+$i])) {
                continue;
            }

            $canvas['data'][$y][$foldPoint-$i] = $row[$foldPoint+$i];
            unset($canvas['data'][$y][$foldPoint+$i]);
        }
    }

    $canvas['size']['x'] = $foldPoint-1;
}


function foldY(&$canvas, $foldPoint): void
{
    $sizeY = $canvas['size']['y'];

    for ($i = 1; $i <= $sizeY - $foldPoint; $i++) {
        if (empty($canvas['data'][$foldPoint+$i])) {
            continue;
        }

        foreach ($canvas['data'][$foldPoint+$i] as $x => $point) {
            $canvas['data'][$foldPoint-$i][$x] = $point;
        }

        unset($canvas['data'][$foldPoint+$i]);
    }

    $canvas['size']['y'] = $foldPoint-1;
}

function printCanvas($canvas): void
{
    for ($y = 0; $y <= $canvas['size']['y']; $y++) {
        for ($x = 0; $x <= $canvas['size']['x']; $x++) {
            echo $canvas['data'][$y][$x] ?? ' ';
        }
        echo PHP_EOL;
    }
}

function countDots($canvas): int
 {
    $count = 0;
    foreach ($canvas['data'] as $row) {
        foreach ($row as $point) {
            $count++;
        }
    }

    return $count;
}


function parseInput($input): array
{
    $instructions = [];
    $canvas = [
        'size' => [
            'y' => 0,
            'x' => 0,
        ],
        'data' => [],
    ];

    foreach ($input as $line) {
        $line=trim($line);

        $coords = explode(',', $line);
        if (count($coords) == 2) {
            $canvas['data'][$coords[1]][$coords[0]] = '#';
            $canvas['size']['y'] = max($canvas['size']['y'], $coords[1]);
            $canvas['size']['x'] = max($canvas['size']['x'], $coords[0]);
        } else {
            if (str_contains($line, 'fold along')) {
                $instructions[] = explode('=', str_replace('fold along ','', $line));
            }
        }

    }
    ksort($canvas['data']);
    return [$canvas, $instructions];
}
