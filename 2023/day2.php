<?php
declare(strict_types=1);

$input =  file_get_contents('day2.txt');
$input = explode(PHP_EOL, $input);

$bagContents = [
    "red" => 13,
    "green" => 13,
    "blue" => 14,
];

$outputPart1 = 0;
foreach ($input as $line) { 
    list($gameId, $rounds) = parseGameInput($line);
    foreach ($rounds as $round) {
        if (!isValidRound($round)) {
            continue 2;
        }
    }
    $outputPart1 += $gameId;
//    echo $gameId . ' : valid' . PHP_EOL;
}
echo 'Part 1 : ' . $outputPart1 . PHP_EOL;

$outputPart2 = 0;
foreach ($input as $line) { 
    list($gameId, $rounds) = parseGameInput($line);
    $necessaryCubes = [
        "red" => 0,
        "green" => 0,
        "blue" => 0,
    ];
    foreach ($rounds as $round) {
        foreach ($round as $color => $amount) {
            if ($amount > $necessaryCubes[$color]) {
                $necessaryCubes[$color] = $amount;
            }
        }
    }
    $outputPart2 += array_reduce($necessaryCubes, function($carry, $item) {return $carry * $item;}, 1);
//    echo $gameId . ' : valid' . PHP_EOL;
}
echo 'Part 2 : ' . $outputPart2 . PHP_EOL;


function isValidRound(array $cubes): bool
{
    global $bagContents;

    foreach ($cubes as $color => $amount) {
        if ($amount > $bagContents[$color]) {
            return false;
        }
    }

    return true;
}

function parseGameInput(string $line): array
{
    list($gameId, $rounds) = explode(': ', $line);

    $gameId = str_replace("Game ", '', $gameId);
    $rounds = explode('; ', $rounds);

    foreach ($rounds as $key => $round) {
        $round = explode(', ',$round);
        $parsedRound = [];
        foreach ($round as $cubes) {
            list($amount, $color) = explode(' ', $cubes);
            $parsedRound[$color] = $amount;
        }
        
        $rounds[$key] = $parsedRound;
    }

    return [
        $gameId,
        $rounds
    ];
}