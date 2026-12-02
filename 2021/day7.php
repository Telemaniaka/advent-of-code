<?php

//$input = file("day7-example.txt");
$input = file("day7-input.txt");

$crabs = explode(',', $input[0]);

//print_r($crabs);
$maxPosition = max($crabs);

$fuelConsumptions = [];

for ($i=0; $i<=$maxPosition; $i++) {

    $fuelConsumption = fuel_calculation($crabs, $i);
    $fuelConsumptions[0][] = $fuelConsumption;

    $fuelConsumption = fuel_calculation2($crabs, $i);
    $fuelConsumptions[1][] = $fuelConsumption;

    //    echo $i.": ".$fuelConsumption.PHP_EOL;
}


//echo min($fuelConsumptions);
echo PHP_EOL;

echo "Part1: " . min($fuelConsumptions[0]);
echo PHP_EOL;

echo "Part2: " . min($fuelConsumptions[1]);
echo PHP_EOL;


function summing(int $number): int
{
    $sum = 0;
    for ($i=1; $i<=$number; $i++) {
        $sum += $i;
    }

    return $sum;
}

function fuel_calculation(array $array, int $position): int
{
    $sum = 0;
    $calculationCache = [];
    foreach ($array as $distance) {
        if (empty($calculationCache[$distance])) {
            $calculationCache[$distance] = abs($distance-$position);
        }

        $cost = $calculationCache[$distance];
        $sum += $cost;
    }

    return $sum;
}

function fuel_calculation2(array $array, int $position): int
{
    $sum = 0;
    $calculationCache = [];
    foreach ($array as $distance) {
        if (empty($calculationCache[$distance])) {
            $calculationCache[$distance] = summing(abs($distance-$position));
        }

        $cost = $calculationCache[$distance];
        $sum += $cost;
    }

    return $sum;
}
