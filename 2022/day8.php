<?php 
require_once('Solver.php');

class Day8Solver extends Solver
{
    private array $forest;
    
    private int $sizeX = 0;
    private int $sizeY = 0;

    private array $tallestSeen = [
        'north' => [],
        'south' => [],
        'east' => [],
        'west' => [],
    ];

    public function __construct($file)
    {
        parent::__construct($file);

        $this->buildForest();
    }

    private function buildForest(): void
    {
        while ($line = $this->readLine()) {
            $line = str_replace(["\n", "\r"], '', $line);
            $this->sizeX++;
            $this->forest[] = str_split($line);
        }
        $this->sizeY = count($this->forest[0]);
    }

    public function solvePart1()
    {
        $visibleTrees = $this->sizeX * 2 + $this->sizeY * 2;
        for ($x = 1; $x < $this->sizeX - 1; $x++){
            for ($y = 1; $y < $this->sizeY - 1; $y++){
                if ($this->isTreeVisible($x, $y)) {
//                    echo "\033[39m" . $this->forest[$x][$y];
                    $visibleTrees++;
                } else {
 //                   echo "\033[32m" . $this->forest[$x][$y];
                }
            }
//            echo PHP_EOL;
        }
//        echo "\033[39m";
        return $visibleTrees - 4 ;
    }

    public function solvePart2()
    {
        $maxScore = 0;
        for ($x = 1; $x < $this->sizeX - 1; $x++){
            for ($y = 1; $y < $this->sizeY - 1; $y++){
                $scenicScore = $this->calculateScenicScore($x, $y);
//                echo "Tree $x - $y -> $scenicScore \n";
//die();
                if ($scenicScore > $maxScore) {
                    $maxScore = $scenicScore;
                }
            }
        }
        return $maxScore;
    }

    private function isTreeVisible($x, $y)
    {
        $visibleFromNorth = $this->visibleFromNorth($x, $y);
        $visibleFromSouth = $this->visibleFromSouth($x, $y);
        $visibleFromEast = $this->visibleFromEast($x, $y);
        $visibleFromWest = $this->visibleFromWest($x, $y);

        if (
            $visibleFromNorth ||
            $visibleFromSouth ||
            $visibleFromEast ||
            $visibleFromWest
        ) {
            return true;
        }

        return false;
    }

    private function visibleFromNorth($x, $y): bool
    {
        $height = $this->forest[$x][$y];
        if (isset($this->tallestSeen['north'][$y])) {
            if ($height > $this->tallestSeen['north'][$y]['size']) {
                $this->tallestSeen['north'][$y] = ['x' => $x, 'size' => $height];
                return true;
            }
            return false;
        }

        for ($i = $x-1; $i >= 0; $i--) {
            $tree = $this->forest[$i][$y];
            if ($height <= $tree) {
                $this->tallestSeen['north'][$y] = ['x' => $i, 'size' => $tree];
                return false;
            }
        }

        $this->tallestSeen['north'][$y] = ['x' => $x, 'size' => $height];
        return true;
    }

    private function visibleFromWest($x, $y): bool
    {
        $height = $this->forest[$x][$y];
        if (isset($this->tallestSeen['west'][$x])) {
            if ($height > $this->tallestSeen['west'][$x]['size']) {
                $this->tallestSeen['west'][$x] = ['y' => $y, 'size' => $height];
                return true;
            }
            return false;
        }

        for ($i = $y-1; $i >= 0; $i--) {
            $tree = $this->forest[$x][$i];
            if ($height <= $tree) {
                $this->tallestSeen['west'][$x] = ['y' => $i, 'size' => $tree];
                return false;
            }
        }

        $this->tallestSeen['west'][$x] = ['y' => $y, 'size' => $height];
        return true;
    }

    private function visibleFromSouth($x, $y): bool
    {
        $height = $this->forest[$x][$y];
        if (isset($this->tallestSeen['south'][$y])) {
            if ($x < $this->tallestSeen['south'][$y]['x']) {
                if ($height > $this->tallestSeen['south'][$y]['size']) {
                    return true;
                }
                return false;
            }
        }

        for ($i = $x+1; $i < $this->sizeX; $i++) {
            $tree = $this->forest[$i][$y];
            if ($height <= $tree) {
                $this->tallestSeen['south'][$y] = ['x' => $i, 'size' => $tree];
                return false;
            }
        }

        $this->tallestSeen['south'][$y] = ['x' => $x, 'size' => $height];
        return true;
    }

    private function visibleFromEast($x, $y): bool
    {
        $height = $this->forest[$x][$y];
        if (isset($this->tallestSeen['east'][$x])) {
            if ($y < $this->tallestSeen['east'][$x]['y']) {
                if ($height > $this->tallestSeen['east'][$x]['size']) {
                    return true;
                }
                return false;
            }
        }

        for ($i = $y+1; $i < $this->sizeY; $i++) {
            $tree = $this->forest[$x][$i];
            if ($height <= $tree) {
                $this->tallestSeen['east'][$x] = ['y' => $i, 'size' => $tree];
                return false;
            }
        }

        $this->tallestSeen['east'][$x] = ['y' => $y, 'size' => $height];
        return true;
    }

    private function calculateScenicScore($x, $y)
    {
        $score  = 1;
        $house = $this->forest[$x][$y];

        // view distance up
        for ($i = $x-1; $i > 0 ; $i--) {
            if ($house <= $this->forest[$i][$y]) {
                break;
            }
        }
        $score = $score * ($x-$i);
//echo $score . PHP_EOL;
        // view distance down
        for ($i = $x+1; $i < $this->sizeX-1 ; $i++) {
            if ($house <= $this->forest[$i][$y]) {
                break;
            }
        }
        $score = $score * ($i-$x);

//echo $score . PHP_EOL;
        // view distance left
        for ($i = $y-1; $i > 0 ; $i--) {
            if ($house <= $this->forest[$x][$i]) {
                break;
            }
        }
        $score = $score * ($y-$i);
//print_r([$y, $i]);
//echo $score . PHP_EOL;
        // view distance right
        for ($i = $y+1; $i < $this->sizeY-1 ; $i++) {
            if ($house <= $this->forest[$x][$i]) {
                break;
            }
        }
        $score = $score * ($i-$y);
//print_r([$y, $i]);
//echo $score . PHP_EOL;
        return $score;
    }
}



$solver = new Day8Solver('./day8-input.txt');
$answer1 = $solver->solvePart1();

echo 'Part 1: ' . $answer1;
echo PHP_EOL;

$answer2 = $solver->solvePart2();
echo 'Part 2: ' . $answer2;
