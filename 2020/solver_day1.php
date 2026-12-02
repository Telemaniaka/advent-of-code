<?php

$input = file("./input_day1_1.txt");

//var_dump($input);exit;

foreach ($input as $key1 => $value1) {
	$value1 = trim($value1);
	foreach ($input as $key2 => $value2) {
		$value2 = trim($value2);
		if ($key1 == $key2) {
			continue;
		}
		if ($value1 + $value2 == 2020) {
			$answer1 = $value1 * $value2;
			break 2;
		}
	}
}

foreach ($input as $key1 => $value1) {
	$value1 = trim($value1);
	foreach ($input as $key2 => $value2) {
		$value2 = trim($value2);
		foreach ($input as $key3 => $value3) {
			$value3 = trim($value3);
			if (count(array_unique([$key1, $key2, $key3])) != 3) {
				continue;
			}
			if ($value1 + $value2 + $value3 == 2020) {
				$answer2 = $value1 * $value2 * $value3;
				break 3;
			}
		}
	}
}


echo $answer1 . "\n";
echo $answer2 . "\n";

