<?php 

$input = file("day8-example.txt");
$input = file("day8-input.txt");

$wireMap = [
    0 => 'abcefg',
    1 => 'cf',
    2 => 'acdeg',
    3 => 'acdfg',
    4 => 'bcdf',
    5 => 'abdfg',
    6 => 'abdefg',
    7 => 'acf',
    8 => 'abcdefg',
    9 => 'abcdfg',
];

$segmentCount = [
    2 => [1],
    3 => [7],
    4 => [4],
    5 => [2,3,5],
    6 => [0,6,9],
    7 => [8],
];


$count1 = $count2 = 0;

foreach ($input as $row) {
    crunch($row);
}

echo PHP_EOL;


echo "Part1: " . $count1;
echo PHP_EOL;

echo "Part2: " . $count2;
echo PHP_EOL;



function crunch($row)
{
    global $wireMap, $count1, $count2;

    list($paterns, $finalReadout) = explode(' | ', $row);
    $paterns = explode(' ', $paterns);


    // build key
    $orderedSegments = [];
    foreach ($paterns as $patern) {
        $orderedSegments[strlen($patern)][] = str_split(orderLetters($patern));
    }

    //print_r($orderedSegments);
    
    
    $decodedWires = [];
    
    //pass1

    //wire a is the one found in the 3 segment code but not in the 2 segment one
    $segment2 = $orderedSegments[2][0];
    $segment3 = $orderedSegments[3][0];
    foreach ($segment3 as $wire) {
        if (!in_array($wire, $segment2)) {
            $decodedWires['a'] = $wire;
            break;
        }
    }

    // wire c is the one in the 6 segment codes that isn't available in the 2 segment code
    foreach ($segment2 as $wire) {
        foreach ($orderedSegments[6] as $number) {
            if (!in_array($wire, $number)) {
                $decodedWires['c'] = $wire;
                continue;
            }
        }
    }

    // wire F is the other one
    foreach ($segment2 as $wire) {
        if ($wire != $decodedWires['c']) {
            $decodedWires['f'] = $wire;
        }
        
    }

    // number 5
    $number5 = null;
    foreach ($orderedSegments[5] as $number) {
        if (!in_array($decodedWires['c'], $number)) {
            $number5 = $number;
            break;
        }
    }

    // wire g
    foreach ($number5 as $wire) {
        if (!in_array($wire, $orderedSegments[4][0]) AND $wire != $decodedWires['a']) {
            $decodedWires['g'] = $wire;
            break;
        }
    }

    // wire d
    $number3 = null;
    foreach ($orderedSegments[5] as $number) {
        if (in_array($decodedWires['f'], $number) AND $number !=$number5) {
            $number3 = $number;
            break;
        }
    }

    foreach ($number3 as $wire) {
        if (!in_array($wire, $decodedWires)) {
            $decodedWires['d'] = $wire;
            break;
        }
    }

    //wire b 
    foreach ($orderedSegments[4][0] as $wire) {
        if (!in_array($wire, $decodedWires)) {
            $decodedWires['b'] = $wire;
            break;
        }
    }

    //wire e 
    foreach ($orderedSegments[7][0] as $wire) {
        if (!in_array($wire, $decodedWires)) {
            $decodedWires['e'] = $wire;
            break;
        }
    }

    //    die();
    $decodedWires = array_flip($decodedWires);
    //print_r($decodedWires);
  
    $finalReadout = explode(' ', trim($finalReadout));

    $output = "";
    $reverseWireMap = array_flip($wireMap);
    foreach ($finalReadout as $segment) {
        $segment = str_split($segment);
        $newSegment = '';
        foreach ($segment as $wire) {
            $newSegment .= $decodedWires[$wire];
        }
        $newSegment = orderLetters($newSegment);

        $decodedNumber = $reverseWireMap[$newSegment];

        if (in_array($decodedNumber, [1,4,7,8])) {
            $count1++;
        }
        $output .= $reverseWireMap[$newSegment]. "";
    }


    $count2 += $output;
}

function orderLetters(string $string): string
{
    $stringParts = str_split($string);
    sort($stringParts);
    return implode($stringParts);
}

function createFingerprint($inputArray): array
{
    $fingerprintArray = [];

    foreach($inputArray as $segment => $wires){
        $wires = str_split($wires);

        foreach ($wires as $wire) {
            @$fingerprintArray[$wire] .= (string) $segment;
        }
    }

    return $fingerprintArray;
}

/*
function decode($patern, $propperWires)
{
    global $wireMap;
    $wireMapFlipped = array_flip($wireMap);

    $stringParts = str_split($patern);
    foreach ($stringParts as $key => $letter) {
        if (!empty($propperWires[$letter])) {
            $stringParts[$key] = $propperWires[$letter];
        }
    }
    
    $newPattern = implode($stringParts);

    return $wireMapFlipped[$newPattern] ?? $newPattern;

}
*/