<?php

declare(strict_types=1);

class Day3Solver
{
    private array $schematic;
    private int $schematicHeight;
    private int $schematicWidth;

    public function __construct()
    {
        $this->schematic = $this->parseInput();
        $this->schematicHeight = count($this->schematic);
        $this->schematicWidth = count($this->schematic[0]);
    }

    public function part1(): int
    {
        $result = 0;
        for ($y=0; $y < $this->schematicHeight; $y++) {
            for ($x=0; $x < $this->schematicWidth; $x++) {
                if ($this->schematic[$y][$x] === '.') {
                    continue;
                }
                if (is_numeric($this->schematic[$y][$x])) {
                    continue;
                }

                $partNumbers = $this->scanForPartNumbers($y, $x);
                $result += array_sum($partNumbers);
            }
        }
        return $result;
    }

    public function part2(): int
    {
        $result = 0;
        for ($y=0; $y < $this->schematicHeight; $y++) {
            for ($x=0; $x < $this->schematicWidth; $x++) {
                if ($this->schematic[$y][$x] !== '*') {
                    continue;
                }

                $partNumbers = $this->scanForPartNumbers($y, $x);

                if (count($partNumbers) != 2) {
                    continue;
                }

                $result += array_reduce($partNumbers, function($carry, $item) {return $carry * $item;}, 1);
            }
        }
        return $result;
    }

    private function scanForPartNumbers($y, $x): array
    {
        $partNumbers = [];

        for ($scanerY = $y-1; $scanerY <= $y+1; $scanerY++) {
            for ($scanerX = $x-1; $scanerX <= $x+1; $scanerX++) {
                if (is_numeric($this->schematic[$scanerY][$scanerX])) {
                    list($partNumberCoord, $partNumberValue) = $this->readPartNumberAt($scanerY, $scanerX);
                    $partNumbers[$partNumberCoord] = $partNumberValue;
                }
            }
        }

        return $partNumbers;
    }

    private function readPartNumberAt($y, $x): array
    {
        $start = -1;
        do {
            if ($x > 0 && is_numeric($this->schematic[$y][$x-1])) {
                $x--;
            } else {
                $start = $x;
            }
        } while ($start < 0);

        $partNumber = $this->schematic[$y][$x];

        do {
            $x++;
            $isNumber = is_numeric($this->schematic[$y][$x]);
            if ($isNumber) {
                $partNumber .= $this->schematic[$y][$x];
            }
        } while ($isNumber && $x < $this->schematicWidth-1);

        return [$y . '_' . $start, $partNumber];
    }

    private function parseInput(): array
    {
        $input =  file_get_contents('day3.txt');
        $input = explode(PHP_EOL, $input);
    
        foreach ($input as $row => $line) {
            $input[$row] = str_split($line,1);
        }
        return $input;
    }
}


$solver = new Day3Solver();

echo "Part 1: " . $solver->part1() . PHP_EOL;

echo "Part 2: " . $solver->part2() . PHP_EOL;

