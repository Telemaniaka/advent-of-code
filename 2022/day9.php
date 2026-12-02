<?php 
require_once('Solver.php');

class Day9Solver extends Solver
{
    private array $knots = [];
    private int $ropeLength = 2;
    private int $trackedKnot = 1;
    private array $visitedPositions = [];

    private array $directionModifiers = [
        'U' => [1,0],
        'D' => [-1,0],
        'L' => [0,1],
        'R' => [0,-1],
    ];

    public function solvePart1()
    {
        $this->knots = array_fill(0, $this->ropeLength, [0,0]);
        while ($command = $this->readLine()) {
            list($direction, $steps) = explode(' ', $command);
            $this->move($direction, $steps);
        }

        //print_r($this->visitedPositions);
        //print_r($this->knots);
        return $this->countVisitedPositions();
    }

    public function solvePart2()
    {
        $this->resetInput();
        $this->ropeLength = 10;
        $this->trackedKnot = 9;
        $this->visitedPositions = [];
        $this->knots = array_fill(0, $this->ropeLength, [0,0]);

//        print_r($this->knots);
        return $this->solvePart1();
    }

    private function move($direction, $steps) {
        list($modifierX, $modifierY) = $this->directionModifiers[$direction];
        for ($i = 0; $i < $steps; $i++) {
            $this->moveHead($modifierX, $modifierY);
            $this->moveTail();
            $this->trackVisitedPosition($this->knots[$this->trackedKnot][0], $this->knots[$this->trackedKnot][1]);
        }
    }

    private function moveHead($modifierX, $modifierY)
    {
        $this->knots[0][0] += $modifierX;
        $this->knots[0][1] += $modifierY;

        //echo "H: {$this->posH[0]},{$this->posH[1]}" . PHP_EOL;
    }

    private function distance($i1, $i2)
    {
        $distanceX = $this->knots[$i1][0] - $this->knots[$i2][0];
        $distanceY = $this->knots[$i1][1] - $this->knots[$i2][1];

        return max(abs($distanceX), abs($distanceY));
    }

    private function moveTail() {
        for ($i=1; $i < $this->ropeLength; $i++) {
            if ($this->distance($i-1, $i) > 1) {
                $this->moveElement($i);
            }
        }
    }


    private function moveElement($i)
    {
        $modifierX = $modifierY = 0;
        $pos1 = $this->knots[$i-1];
        $pos2 = $this->knots[$i];

        if ( $pos1[0] != $pos2[0]) {
            $modifierX = ($pos1[0] > $pos2[0]) ? 1 : -1;
        }

        if ( $pos1[1] != $pos2[1]) {
            $modifierY = ($pos1[1] > $pos2[1]) ? 1 : -1;
        }

        $this->knots[$i][0] += $modifierX;
        $this->knots[$i][1] += $modifierY;

        //echo "T: {$this->posT[0]},{$this->posT[1]}" . PHP_EOL;
    }

    private function trackVisitedPosition($x, $y)
    {
        if (!isset($this->visitedPositions[$x])) {
            $this->visitedPositions[$x] = [];
        }

        if (isset($this->visitedPositions[$x][$y])) {
            return;
        }

        $this->visitedPositions[$x][$y] = 1;
    }

    private function countVisitedPositions() {
        $counter = 0;
        foreach ($this->visitedPositions as $row) {
            $counter += count($row);
        }
        return $counter;
    }
}



$solver = new Day9Solver('./day9-input.txt');
$answer1 = $solver->solvePart1();

echo 'Part 1: ' . $answer1;
echo PHP_EOL;

$answer2 = $solver->solvePart2();
echo 'Part 2: ' . $answer2;
