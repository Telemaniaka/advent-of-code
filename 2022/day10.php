<?php 
require_once('Solver.php');

class Day10Solver extends Solver
{
    private $runningInstruction = null;
    private int $registerX = 1;
    private int $registerY = 0;


    public function solvePart1()
    {
        $endOfProgram = false;
        $cycle = 0;
        $signalStrength = 0;
        $countAtCycle = 20;

        while (!$endOfProgram) {
            $cycle++;
            //echo $cycle . PHP_EOL;

            if (empty($this->runningInstruction)) {
                $command = $this->readLine();
                //echo $command . PHP_EOL;
                if(empty($command)) {
                    $endOfProgram = true;
                }
            } else {
                $command = $this->runningInstruction;
            };

            if ($cycle == $countAtCycle) {
                //echo '->' . $this->registerX . PHP_EOL;

                $signalStrength += $cycle * $this->registerX;

                $countAtCycle += 40;
            }

            
            $row = explode(' ', $command);

            if (isset($row[1])) {
                list($instruction, $value) = $row;
                $this->$instruction($value);
            }

            //echo PHP_EOL;
        }

        return $signalStrength;
    }

    public function solvePart2()
    {
        $this->resetInput();
        $this->registerX = 1;
        $endOfProgram = false;
        $cycle = 0;
        $signalStrength = 0;
        $countAtCycle = 20;

        while (!$endOfProgram) {
            $cycle++;
            //echo $cycle . PHP_EOL;

            if (empty($this->runningInstruction)) {
                $command = $this->readLine();
                //echo $command . PHP_EOL;
                if(empty($command)) {
                    $endOfProgram = true;
                    continue;
                }
            } else {
                $command = $this->runningInstruction;
            };

            $this->drawPixel($cycle);

            $row = explode(' ', $command);

            if (isset($row[1])) {
                list($instruction, $value) = $row;
                $this->$instruction($value);
            }

            //echo PHP_EOL;
        }
    }

    private function noop($value)
    {
        return;
    }

    private function addX($value)
    {
        $internalValue = $value;
        if (empty($this->runningInstruction)) {
            $this->runningInstruction = 'addX ' . $value;
            return;
        }

        $this->registerX += $internalValue;
        $this->runningInstruction = null;
        return;
    }

    private function drawPixel()
    {
        static $cell = 0;
        if ($this->registerX-1 <= $cell && $this->registerX+1 >= $cell) {
            echo '#';
        } else {
            echo ' ';
        }

        //echo $cell . "|" . $this->registerX . PHP_EOL;
        if ($cell == 39) {
            echo PHP_EOL;
            $cell = 0;
            return;
        }

        $cell++;
    }
}



$solver = new Day10Solver('./day10-input.txt');
$answer1 = $solver->solvePart1();

echo 'Part 1: ' . $answer1;
echo PHP_EOL;

echo 'Part 2: ' . PHP_EOL;
$answer2 = $solver->solvePart2();
