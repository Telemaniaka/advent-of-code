<?php 

$input = file("day2-input.txt");

$x1 = $y1 = 0;

foreach ($input as $line) {
    $command = explode(' ', $line);

    switch ($command[0]) {
        case "forward":
            $x1 += $command[1];
            break;
        case "up":
            $y1 -= $command[1];
            break;
        case "down":
            $y1 += $command[1];
            break;
    }
}



echo "Part1: " . $x1*$y1;
echo PHP_EOL;


$x2 = $y2 = $aim = 0;

foreach ($input as $line) {
    $command = explode(' ', $line);

    switch ($command[0]) {
        case "forward":
            $x2 += $command[1];
            $y2 += $aim * $command[1];
            break;
        case "up":
            $aim -= $command[1];
            break;
        case "down":
            $aim += $command[1];
            break;
    }
}


echo "Part2: " . $x2*$y2;