<?php

$input = file("day6-input.txt");
$school = explode(',', $input[0]);

echo "Part1: " . multiplyFish($school,80);
echo PHP_EOL;

echo "Part2: " . multiplyFish($school, 256);
echo PHP_EOL;


function multiplyFish($input, $days):int
{
    $fishCount = count($input);
        
    $startOfDayFish = [0, 0, 0, 0, 0, 0, 0, 0, 0];
    // transform individual fish array into a grouped fish array
    foreach ($input as $fish) {
        $startOfDayFish[(int)$fish]++;
    }

    for ($day = 0; $day < $days; $day++) {
        $endOfDayFish = [0, 0, 0, 0, 0, 0, 0, 0, 0];
        for ($i = 8; $i >= 0; $i--) {
            if($i == 0) {
                $endOfDayFish[6] += $startOfDayFish[$i];
                $endOfDayFish[8] += $startOfDayFish[$i];
                $fishCount += $startOfDayFish[$i];
                continue;
            }

            $endOfDayFish[$i-1] += $startOfDayFish[$i];
        }
        $startOfDayFish = $endOfDayFish;
    }

    return $fishCount;
}