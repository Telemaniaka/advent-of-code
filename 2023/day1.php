<?php
declare(strict_types=1);


$input =  file_get_contents('day1.txt');
$input = explode(PHP_EOL, $input);

$numbers_part1 = [];

foreach ($input as $line) {
    $chars = str_split($line, 1);
    $firstNumber = '';
    $lastNumber = '';

    foreach ($chars as $char) {
        if (is_numeric($char)) {
            if($firstNumber === '') {
                $firstNumber = $char;
            }
            $lastNumber = $char;
        }
    }
    $numbers_part1[] = $firstNumber . $lastNumber;
}
echo "solution 1: " . array_sum($numbers_part1) . PHP_EOL;


$numbers_part2 = [];

foreach ($input as $line) {
    $numbers = grabNumbers($line);
    $n1 = current($numbers);
    $n2 = end($numbers);
    $numbers_part2[] = $n1 . $n2;
//    echo $line . ' => ' . $n1 . $n2 . PHP_EOL;
}

//print_r($numbers_part2);
echo "solution 2: " . array_sum($numbers_part2) . PHP_EOL;


function grabNumbers($string): array
{
    $output = [];

    static $wordToNumber = [
        'zero' => 0,
        'one' => 1,
        'two' => 2,
        'three' => 3,
        'four' => 4,
        'five' => 5,
        'six' => 6,
        'seven' => 7,
        'eight' => 8,
        'nine' => 9,
        '0' => 0,
        '1' => 1,
        '2' => 2,
        '3' => 3,
        '4' => 4,
        '5' => 5,
        '6' => 6,
        '7' => 7,
        '8' => 8,
        '9' => 9,
    ];

    foreach (array_keys($wordToNumber) as $word) {
        $position = strpos($string , $word);
        if ($position !== false) {
            $output[$position] = $wordToNumber[$word];
            $output[strrpos($string , $word)] = $wordToNumber[$word];
        }
    }

    ksort($output);
    return $output;
}