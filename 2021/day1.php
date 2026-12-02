<?php


$input = file("day1-input.txt");

$counter1 = 0;
$previousMeasurment = null;

foreach ($input as $line) {
    if($previousMeasurment != null && $previousMeasurment < $line){
        $counter1++;
    }
    $previousMeasurment = $line;
}


$counter2 = 0;
$previousWindow = null;
for($i = 0; $i <= count($input)-3; $i++) {
    $window = $input[$i] + $input[$i+1] + $input[$i+2];

    if($previousWindow != null && $previousWindow < $window){
        $counter2++;
    }
    $previousWindow = $window;
}

echo "part1: " . $counter1;
echo PHP_EOL;
echo "part1: " . $counter2;