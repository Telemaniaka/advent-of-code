<?php

$input = file("day5-input.txt");

$listOfVents = parseInputIntoLists($input);

$map = [];

foreach ($listOfVents as $vent) {
    list($x1, $y1, $x2, $y2) = $vent;
    
    if ($x1 == $x2 OR $y1 == $y2) {
        drawOnMap($map, $x1, $y1, $x2, $y2);
    }
}

//print_r($map);
$counter = 0;
foreach ($map as $line) {
    foreach ($line as $column) {
        if ($column > 1) {
            $counter++;
        }
    }
}

echo "Part1: " . $counter;
echo PHP_EOL;

foreach ($listOfVents as $vent) {
    list($x1, $y1, $x2, $y2) = $vent;
    if ($x1 != $x2 AND $y1 != $y2) {
        drawOnMap($map, $x1, $y1, $x2, $y2);
    }
}

//print_r($map);
$counter = 0;
foreach ($map as $line) {
    foreach ($line as $column) {
        if ($column > 1) {
            $counter++;
        }
    }
}

echo "Part2: " . $counter;
echo PHP_EOL;


function parseInputIntoLists(array $input): array
{
    $listOfVents = [];

    foreach ($input as $line) {
        $startEnd = explode(' -> ', $line);

        $start = explode(',', $startEnd[0]);
        $end = explode(',', $startEnd[1]);

        $listOfVents[] = [
            $start[0],
            $start[1],
            $end[0],
            $end[1]
        ];
    }

    return $listOfVents;
}

function drawOnMap(&$map, int $x1, int $y1, int $x2, int $y2): void
{
    if ($x1 == $x2) {
        if ($y1 > $y2) {
            list($y1, $y2) = [$y2, $y1];
        }

        for ($i=$y1; $i<=$y2; $i++) {
            if (empty($map[$i][$x1])) {
                $map[$i][$x1] = 0;
            }
            $map[$i][$x1]++;
        }
        return;
    }

    if ($y1 == $y2) {
        if ($x1 > $x2) {
            list($x1, $x2) = [$x2, $x1];
        }
        for ($i=$x1; $i<=$x2; $i++) {
            if (empty($map[$y1][$i])) {
                $map[$y1][$i] = 0;
            }
            $map[$y1][$i]++;
        }
        return;
    }

    $x_step = $y_step = 1;
    if ($x1 > $x2) {
        $x_step = -1;
    }

    if ($y1 > $y2) {
        $y_step = -1;
    }

    $x = $x1;
    $y = $y1;

//    print_r([$x,$x2,$y,$y2]);

    while (true) {
//        print_r([$x,$x2,$y,$y2]);
        if (empty($map[$y][$x])) {
            $map[$y][$x] = 0;
        }
        $map[$y][$x]++;

        if ($x == $x2 && $y == $y2) {
            break;
        }
        
        $x += $x_step;
        $y += $y_step;
    };
}