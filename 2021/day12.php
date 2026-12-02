<?php

$input = file("day12-input.txt");
//$input = file("day12-example3.txt");


$graph = parseInput($input);

//print_r($graph);

$completedPathsCount = 0;

$part2Switch = false;

traverseGraph("start");


echo PHP_EOL;

echo "Part1: " . $completedPathsCount;
echo PHP_EOL;



$part2Switch = true;
$completedPathsCount = 0;

traverseGraph("start");

echo "Part2: " . $completedPathsCount;

echo PHP_EOL;
echo PHP_EOL;

function traverseGraph($currentNode, $path = []): void
{
    global $graph, $part2Switch, $completedPathsCount;

    if (ctype_lower($currentNode) AND in_array($currentNode, $path)) {
        if (!$part2Switch) {
            return;
        }
        if (pathHasDoubleSmallCave($path) || $currentNode == 'start') {
            return;
        }
    }

    $path[] = $currentNode;

    foreach ($graph[$currentNode] as $connectedNode) {
        if ($connectedNode == 'end') {
            $completedPathsCount++;
            //$completedPaths[] = implode(',', $path);
            continue;
        }
        traverseGraph($connectedNode, $path);
    }
}

// yes, php has array_count_values(), but using it directly seems a bit unfair
function pathHasDoubleSmallCave($path): bool
{
    $pathLength = count($path);
    for ($i=0; $i < $pathLength-1; $i++) {
        if (!ctype_lower($path[$i])){
            continue;
        }
        for($p = $i+1; $p < $pathLength; $p++) {
            if ($path[$i] == $path[$p]) {
                //print_r($path);
                return true;
            }
        }
    }

    return false;
}

function parseInput($input): array
{
    $graph = [];

    foreach ($input as $row) {
        $row = explode('-', trim($row));
        $graph[$row[0]][] = $row[1];
        $graph[$row[1]][] = $row[0];
    }

    return $graph;
}