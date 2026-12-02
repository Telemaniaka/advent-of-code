<?php 
require_once('Solver.php');

class Day5Solver extends Solver
{
    private array $stacks = [];

    public function __construct($file)
    {
        parent::__construct($file);
        $this->buildStacks();
        ini_set('memory_limit','512M');

    }
    public function solvePart1()
    {
        while ($row = $this->readLine()) {
            preg_match('/move (\d+) from (\d+) to (\d+)/', $row, $matches);
            array_shift($matches);
            list($number, $from, $to) = $matches;
            $this->moveCrates($number, $from, $to);
        }
        
        $answer = '';
        foreach ($this->stacks as $stack) {
            $answer .= end($stack);
        }

        return $answer;
    }

    public function solvePart2()
    {
        while ($row = $this->readLine()) {
            preg_match('/move (\d+) from (\d+) to (\d+)/', $row, $matches);
            array_shift($matches);
            list($number, $from, $to) = $matches;
            $this->moveCrateStacks($number, $from, $to);
        }
        
        $answer = '';
        foreach ($this->stacks as $stack) {
            $answer .= end($stack);
        }

        return $answer;
    }

    public function buildStacks()
    {
        while ($row = $this->readLine()) {
            if ($row == "\n") {
                return;
            }
            $row = str_split($row);
            $stacks = array_chunk($row, 4);
            foreach ($stacks as $id => $stack) {
                if ($stack[1] != ' ') {
                    $this->stacks[(int)$id][] = $stack[1];
                }
            }
        }
        ksort($this->stacks);
        foreach ($this->stacks as $id => $stack) {
            $stack = array_reverse($stack);
            unset($stack[0]);
            $this->stacks[$id] = $stack;
        }
    }
    
    public function moveCrates(int $number, int $from, int $to): void
    {
        $from--;
        $to--;

        for ($i = 0; $i < $number; $i++) {
            $crate = array_pop($this->stacks[$from]);
            $this->stacks[$to][] = $crate;
        }
    }

    public function moveCrateStacks(int $number, int $from, int $to): void
    {
        $from--;
        $to--;

        $chunk = array_slice($this->stacks[$from], $number*-1, $number);
        array_splice($this->stacks[$from], $number*-1, $number);
        array_push($this->stacks[$to], ...$chunk);
    }

}



$solver = new Day5Solver('./day5-6mb.txt');
$answer1 = $solver->solvePart1();

echo 'Part 1: ' . $answer1;
echo PHP_EOL;
unset($solver);
$solver = new Day5Solver('./day5-6mb.txt');
$answer2 = $solver->solvePart2();
echo 'Part 2: ' . $answer2;
