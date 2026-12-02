<?php 

$input = file("day3-input.txt");

$rotated_input = [];


//print_r($input);

foreach ($input as $line) {
    $len = strlen($line);
    for ($i = 0; $i < $len-1; ++$i) {
        $rotated_input[$i][] = $line[$i];
    }
}
//print_r($rotated_input);

// I am aware that here it would be best to use bitwise opeartors. but I'm gona cheese it anyway.
// also I am aware there is a build in php function that would return the number of ocurences of a repeating value in an array. see above about cheesing it. 
$gamma_rate = '';
$epsilon_rate = '';
foreach ($rotated_input as $row) {
    $ones = $zeroes = 0;
    foreach ($row as $value) {
        if ($value == 1) {
            $ones++;
        } else {
            $zeroes++;
        }
    }
    //print_r([$ones, $zeroes]);
    if ($ones > $zeroes) {
        $gamma_rate .= '1';
        $epsilon_rate .= '0';
    } else {
        $gamma_rate .= '0';
        $epsilon_rate .= '1';
    }
}


echo "Part1: " . bindec($gamma_rate) * bindec($epsilon_rate);
echo PHP_EOL;

$oxigenGenerator = filterOutReadings($input);
$co2Scrubber = filterOutReadings($input, true);

//print_r($oxigenGenerator);
//print_r($co2Scrubber);

echo "Part2: " . bindec($oxigenGenerator) * bindec($co2Scrubber);


function filterOutReadings($data, $lowerHalf = false, $i=0)
{
    $dataLength = count($data);
    if ($dataLength <= 1) {
        return current($data);
    }

    $counter = 0;
    foreach ($data as $number) {
        $counter += $number[$i];
    }

    $dominantBit = 0;
    if ($counter >= $dataLength/2) {
        if ($lowerHalf) {
            $dominantBit = 0;
        } else {
            $dominantBit = 1;
        }
    } else {
        if ($lowerHalf) {
            $dominantBit = 1;
        } else {
            $dominantBit = 0;
        }
    }

//    echo "counter: (" . $i . ")" . $counter . '/' . $dataLength . PHP_EOL;

//    echo "dominant bit: (" . $i . ")" . $dominantBit . PHP_EOL;

    foreach ($data as $key => $number) {
        if ((int)$number[$i] != $dominantBit) {
            unset($data[$key]);
        }
    }

//    echo "data count: " . $dataLength . PHP_EOL;
    return filterOutReadings($data, $lowerHalf, $i+1);
}