<?php

$input = file("day14-input.txt");
//$input = file("day14-example.txt");

list($polymer, $rules) = parseInput($input);

$elementCount = $pairCount = [];

//echo $polymer . PHP_EOL;
analyzePolymer($polymer);


for ($step = 0; $step < 10; $step ++) { 
    step();
}

//print_r([$elementCount, $pairCount]);

echo "Part1: " . max($elementCount) - min($elementCount);
echo PHP_EOL;

for ($step = 10; $step < 40; $step ++) { 
    step();
}

echo "Part2: " . max($elementCount) - min($elementCount);
echo PHP_EOL;


function step(): void
{
    global $rules, $elementCount, $pairCount;

    $newPairCount = [];
    foreach ($rules as $pair => $insert) {
        if (empty($pairCount[$pair])) {
            continue;
        }
        
        $count = $pairCount[$pair];

        if (empty($elementCount[$insert])) {
            $elementCount[$insert] = 0;
        }
        $elementCount[$insert] += $count;

        $pair = str_split($pair);
        $newPair1 = $pair[0] . $insert;
        if (empty($newPairCount[$newPair1])) {
            $newPairCount[$newPair1] = 0;
        }
        $newPairCount[$newPair1] += $count;

        $newPair2 = $insert . $pair[1];
        if (empty($newPairCount[$newPair2])) {
            $newPairCount[$newPair2] = 0;
        }
        $newPairCount[$newPair2] += $count;
    }

    $pairCount = $newPairCount;
}

function analyzePolymer($polymer): void
{
    global $elementCount, $pairCount;

    $polymer = str_split($polymer);

    for ($i = 0; $i < count($polymer)-1; $i ++) {
        if (!isset($elementCount[$polymer[$i]])) {
            $elementCount[$polymer[$i]] = 0;
        }
        $elementCount[$polymer[$i]] ++;

        $pair = $polymer[$i] . $polymer[$i+1];
        if (!isset($pairCount[$pair])) {
            $pairCount[$pair] = 0;
        }
        $pairCount[$pair] ++;
    }

    
    if (!isset($elementCount[$polymer[$i]])) {
        $elementCount[$polymer[$i]] = 0;
    }
    $elementCount[$polymer[$i]] ++;
}

function parseInput($input): array
{
    $polymer = trim($input[0]);
    $rules = [];

    for ($i=2; $i < count($input); $i++) {
        $rule = explode(' -> ', trim($input[$i]));
        $rules[$rule[0]] = $rule[1];
    }

    return [$polymer, $rules];
}