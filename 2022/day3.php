<?php 
require_once('Solver.php');

class Day3Solver extends Solver
{

    public function solvePart1()
    {
        $sum = 0;
        while ($rucksack = $this->readLine()) {
            $item = $this->findCommonItem($rucksack);
            $sum += $this->convertToPriority($item);
        }
        return $sum;
    }

    public function solvePart2()
    {
        $this->resetInput();
        $sum = 0;
        while ($rucksack1 = $this->readLine()) {
            $rucksack2 = $this->readLine();
            $rucksack3 = $this->readLine();
            $item = array_intersect(str_split($rucksack1),str_split($rucksack2),str_split($rucksack3));
            $sum += $this->convertToPriority(current($item));
        }
        return $sum;
    }

    private function convertToPriority(string $char): int
    {
        $code = ord($char);
        if ($code > 96) {
            return $code - 96;
        }

        return $code - 38;
    }
    
    private function findCommonItem($contents): string
    {
        $contents = str_split($contents);
        $compartments = array_chunk($contents, ceil(count($contents)/2));
        $item = array_intersect($compartments[0],$compartments[1]);
        return current($item);
    }
}



$solver = new Day3Solver('./day3-input.txt');
$answer1 = $solver->solvePart1();

echo 'Part 1: ' . $answer1;
echo PHP_EOL;

$answer2 = $solver->solvePart2();
echo 'Part 2: ' . $answer2;
