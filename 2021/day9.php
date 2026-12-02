<?php

$input = file("day9-example.txt");
$input = file("day9-input.txt");

$map = [];
$i = 0;

$maxRows = count($input);
$maxcolumns = count(str_split(trim($input[0])));


foreach ($input as $row) {
    $row = str_split(trim($row));
    
    foreach ($row as $number) {
        $map[$i][] = $number;
    }
    $i++;
}

$lowPoints = [];
$basinSizes = [];
$exploredPlaces = [];


foreach ($map as $y => $row) {
    foreach ($row as $x => $number) {
        $up = $map[$y-1][$x] ?? null;
        $left = $map[$y][$x-1] ?? null;
        $right = $map[$y][$x+1] ?? null;
        $down = $map[$y+1][$x] ?? null;

        foreach ([$up, $left, $right, $down] as $height) {
            if ($height === null) {
                continue;
            }
            if ($height <= $number) {
                continue 2;
            }
        }
        $lowPoints[] = 1+$number;
        $exploredPlaces = [];
        $basinSize = exploreAdjecent($x, $y);
        //echo $basinSize . PHP_EOL;
        $basinSizes[] = count($exploredPlaces);
    }
}

rsort($basinSizes);
//print_r($basinSizes);

echo PHP_EOL;

echo "Part1: " . array_sum($lowPoints);
echo PHP_EOL;

echo "Part2: " . ($basinSizes[0] * $basinSizes[1] * $basinSizes[2]);
echo PHP_EOL;


function exploreAdjecent($x, $y): int
{
    global $exploredPlaces, $map;

    if (!isset($map[$y][$x])) {
        return 0;
    }

    if ($map[$y][$x] == 9) {
        return 0;
    }

    if (in_array($x.",".$y, $exploredPlaces)) {
        return 0;
    }

    $count = 1;

    $exploredPlaces[] = $x.",".$y;
    // top
    $count += exploreAdjecent($x, $y-1);
    // left
    $count += exploreAdjecent($x-1, $y);
    // right
    $count += exploreAdjecent($x+1, $y);
    // bottom
    $count += exploreAdjecent($x, $y+1);

    return $count;
}