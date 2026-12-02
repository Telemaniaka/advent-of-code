<?php 
require_once('Solver.php');

class Day6Solver extends Solver
{
    private int $bufferSize = 4;
    private array $buffer = [];

    public function __construct($file)
    {
        parent::__construct($file);
        $this->flushBuffer();
    }
    
    private function flushBuffer(): void
    {
        //i know about array_fill, yes
        for ($i = 0; $i < $this->bufferSize; $i++) {
            $this->buffer[$i] = null;
        }
    }

    public function solvePart1()
    {
        $counter = 0;
        while ($char = $this->readChar()) {
            $this->addToBufer($char);
            $counter++;
            if ($this->isBufferUnique()) {
                break;
            }
        }
        return $counter;
    }

    public function solvePart2()
    {
        $this->resetInput();
        $this->bufferSize = 14;
        $this->flushBuffer();

        return $this->solvePart1();
    }

    private function addToBufer(string $char): void
    {
        for ($i = 1; $i < $this->bufferSize; $i++) {
            $this->buffer[$i-1] = $this->buffer[$i];
        }
        $this->buffer[$this->bufferSize-1] = $char;
    }

    private function isBufferUnique(): bool
    {
		if ($this->buffer[0] === null) {
			return false;
		}
        $seenElements = [];
        for ($i = 0; $i < $this->bufferSize; $i++) {
            if (isset($seenElements[$this->buffer[$i]])) {
                return false;
            }
            $seenElements[$this->buffer[$i]] = 1;
        }
        return true;
    }
}



$solver = new Day6Solver('./day6-input.txt');
$answer1 = $solver->solvePart1();

echo 'Part 1: ' . $answer1;
echo PHP_EOL;

$answer2 = $solver->solvePart2();
echo 'Part 2: ' . $answer2;
