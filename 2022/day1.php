<?php 

$solver = new Day1Solver('./day1-input.txt');
$answer1 = $solver->solvePart1();

echo 'Part 1: ' . $answer1;
echo PHP_EOL;

$answer2 = $solver->solvePart2();
echo 'Part 2: ' . $answer2;

class Day1Solver
{
    protected $fp;
    protected array $suplies;

    public function __construct($file)
    {
        $this->fp = fopen($file, "r");
        if (empty($this->fp)) {
            throw new Exception('Could not open File: ' . $file);
        }
    }

    public function solvePart1()
    {
        $maxCalories = 0;
        $currentElve = 0;
        while ($row = $this->readLine())
        {
            $row = str_replace(["\n","\r"], '', $row);
            if ($row === '') {
                $this->suplies[] = $currentElve;
                $currentElve = 0;
                continue;
            }
            $currentElve += intval($row);
        }
        arsort($this->suplies);
        print_r($this->suplies);
die();
        rsort($this->suplies);
        return $this->suplies[0];
    }

    public function solvePart2()
    {
        if (empty($this->suplies)) {
            $this->solvePart1;
        }

        return $this->suplies[0] + $this->suplies[1] + $this->suplies[2];
    }


    private function readLine(): ?string
    {
        return fgets($this->fp) ?? null;
    }

    public function __destruct()
    {
        fclose($this->fp);
    }
}