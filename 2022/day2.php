<?php 
require_once('Solver.php');

class Day2Solver extends Solver
{
    protected $beatenBy = [
        'A' => 'B',
        'B' => 'C',
        'C' => 'A',
    ];

    protected $beats = [
        'A' => 'C',
        'B' => 'A',
        'C' => 'B',
    ];

    protected $decodedResponce = [
        'X' => 'A',
        'Y' => 'B',
        'Z' => 'C',
    ];

    protected $shapeScore = [
        'A' => '1',
        'B' => '2',
        'C' => '3',
    ];

    public function solvePart1()
    {
        $score = 0;
         while ($row = $this->readLine())
        {
            list($opponentShape, $yourShape) = explode(' ', $row);
            $score += $this->scoreRound($opponentShape, $this->decodedResponce[$yourShape]);
        }
        
        return $score;
    }

    public function solvePart2()
    {
        $this->resetInput();
        $score = 0;
        while ($row = $this->readLine())
        {
            list($opponentShape, $roundOutcome) = explode(' ', $row);
            $score += $this->scoreRound($opponentShape, $this->picShape($opponentShape, $roundOutcome));
        }
        
        return $score;
    }

    protected function scoreRound($opponentShape, $yourShape): int
    {
        $shapeScore = $this->shapeScore[$yourShape];
        
        if ($opponentShape == $yourShape) {
            return 3 + $shapeScore;
        }

        if ($yourShape == $this->beatenBy[$opponentShape]) {
            return 6 + $shapeScore;
        }

        return $shapeScore;
    }

    protected function picShape($opponentShape, $roundOutcome): string
    {
        switch($roundOutcome) {
         case "X":
            return $this->beats[$opponentShape];
            break;
         case "Y":
            return $opponentShape;
            break;
         case "Z":
            return $this->beatenBy[$opponentShape];
            break;
        }
    }
}



$solver = new Day2Solver('./day2-input.txt');
$answer1 = $solver->solvePart1();

echo 'Part 1: ' . $answer1;
echo PHP_EOL;

$answer2 = $solver->solvePart2();
echo 'Part 2: ' . $answer2;
