<?php

$input = file("day4-input.txt");

list($drawnNumbers, $boards, $numberLocations) = processInput($input);

$winningBoards = [];

foreach ($drawnNumbers as $number) {
    $number = (int)$number;
    foreach ($numberLocations[$number] as $location ) {
        list($board, $row, $column) = $location;
        if (empty($boards[$board])) {
            continue;
        }
        $boards[$board][$row][$column] = 'x';

        if (boardIsWinner($boards[$board], $row, $column)) {
            $winningBoards[] = $number * calculateBoard($boards[$board]);
            unset($boards[$board]);
        }
    }
}

echo "Part1: " . reset($winningBoards);
echo PHP_EOL;

echo "Part2: " . end($winningBoards);
echo PHP_EOL;


function processInput($input)
{
    //first line of the input is the order of the drawn numbers
    $drawnNumbers = explode(',', trim($input[0]));

    $inputLength = count($input);

    $boards = $numberDict = [];

    $board = $x = $y = 0;
    // skipping empty line
    for ($i=2; $i < $inputLength; $i++) {
        if ($input[$i] == "\n") {
            $board ++;
            $y = 0;
            continue;
        }

        $numbers = str_split($input[$i], 3);

        // build a dictionary of all number's positions across the boards to speed up the marking and checking for winners. 
        foreach ($numbers as $x => $number) {
            $number = (int)$number;
            $boards[$board][$y][$x] = $number;

            // [board, row, column]
            $numberDict[$number][] = [$board, $y, $x];
        }

        $y++;
    }

    return [
        $drawnNumbers,
        $boards,
        $numberDict
    ];
}

function boardIsWinner(array $board, int $row, int $column): bool
{
    $winner = true;
    for ($x=0; $x < count($board[$row]); $x++) {
        if ($board[$row][$x] != 'x') {
            $winner = false;
        }
    }

    if ($winner) {
        return true;
    }

    $winner = true;
    for ($y=0; $y < count($board); $y++) {
        if ($board[$y][$column] != 'x') {
            $winner = false;
        }
    }

    return $winner;
}

function calculateBoard(array $board): int
{
    $sum = 0;

    for ($y=0; $y < count($board); $y++) {
        for ($x=0; $x < count($board[$y]); $x++) {
            if ($board[$y][$x] != 'x') {
                $sum += $board[$y][$x];
            }
        }
    }


    return $sum;
}