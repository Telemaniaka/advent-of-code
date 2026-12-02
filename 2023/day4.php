<?php

$input = parseInput();

$sum = 0;
foreach ($input as $card) {
    $numbers = array_intersect($card['winningNumbers'], $card['cardNumbers']);
    if (count($numbers) > 0) {
        $sum += pow(2, count($numbers)-1);
   }
}
echo "Part 1: " . $sum . PHP_EOL;

$cardCount = [];
$maxCards = count($input);
foreach ($input as $id => $card) {
    if (!isset($cardCount[$id])) {
        $cardCount[$id] = 1;
    }

    $numbers = array_intersect($card['winningNumbers'], $card['cardNumbers']);
    if (count($numbers) > 0) {
        for ($i = 1; $i <= count($numbers); $i++) {
            if ($id+$i > $maxCards) {
                continue;
            }
            if (!isset($cardCount[$id+$i])) {
                $cardCount[$id+$i] = 1;
            }
            $cardCount[$id + $i] = $cardCount[$id + $i] + 1 * $cardCount[$id];
        }
    }
}
//print_r($cardCount);
echo "Part 2: " . array_sum($cardCount) . PHP_EOL;


function parseInput(): array
{
    $input =  file_get_contents('day4.txt');
    $input = explode(PHP_EOL, $input);

    $output = [];
    foreach ($input as $row => $line) {
        list($cardId, $data) = explode(':', $line);
        $cardId = str_replace('Card', '', $cardId);
        $cardId = intval($cardId);

        list($winningNumbers, $cardNumbers) = explode(' |', $data);
        $winningNumbers = str_split($winningNumbers,3);
        $cardNumbers = str_split($cardNumbers,3);

        $output[$cardId] = [
            'winningNumbers' => $winningNumbers,
            'cardNumbers' => $cardNumbers,
        ];
    }

    return $output;
}