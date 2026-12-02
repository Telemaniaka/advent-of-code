<?php 
require_once('Solver.php');

class Day3Solver extends Solver
{

    public function solvePart1()
    {
        $count = 0;
        while ($row = $this->readLine())
        {
            list($pair1, $pair2) = explode(',', $row);
            if ($this->containedCompletely($pair1, $pair2)) {
                $count++;
            }
        }
        return $count;
    }

    public function solvePart2()
    {
        $this->resetInput();
        $count = 0;
        while ($row = $this->readLine())
        {
            list($pair1, $pair2) = explode(',', $row);
            if ($this->overlap($pair1, $pair2)) {
                $count++;
            }
        }
        return $count;
    }

    private function containedCompletely($range1, $range2): bool
    {
        list($start1, $end1) = explode('-', $range1);
        list($start2, $end2) = explode('-', $range2);

        if ($start1 == $start2 || $end1 == $end2) {
            return true;
        }
        
        if ($start1 < $start2) {
            if ($end1 >= $end2) {
                return true;
            }
            return false;
        }

        if ($end2 >= $end1) {
            return true;
        }
        return false;
    }

    private function overlap($range1, $range2): bool
    {
        list($start1, $end1) = explode('-', $range1);
        list($start2, $end2) = explode('-', $range2);

        if ($start1 == $start2 || $end1 == $end2) {
            return true;
        }
        
        if ($start1 < $start2) {
            if ($end1 >= $start2) {
                return true;
            }
            return false;
        }

        if ($start1 <= $end2) {
            return true;
        }
        return false;
    }
}



$solver = new Day3Solver('./day4-input.txt');
$answer1 = $solver->solvePart1();

echo 'Part 1: ' . $answer1;
echo PHP_EOL;

$answer2 = $solver->solvePart2();
echo 'Part 2: ' . $answer2;
