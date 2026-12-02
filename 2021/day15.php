<?php

$input = file("day15-input2.txt");
// $input = file("day15-example.txt");

// $time = microtime(true);
// $pathFinder = new AStar($input);

// $pathFinder->setStartCoordinates(0,0);
// $pathFinder->setEndCoordinates(strlen(end($input))-1,count($input)-1);
// $pathFinder->findPath();

// exec('clear');
// echo chr(27).chr(91).'H'.chr(27).chr(91).'J';   //^[H^[J  
// echo "Part1: " . $pathFinder->finalRisk();
// echo " (" . microtime(true) - $time . "s)";
// echo PHP_EOL;

// $pathFinder->printMap();

$time = microtime(true);
$pathFinder = new AStar2($input);

$pathFinder->setStartCoordinates(0,0);
$pathFinder->setEndCoordinates(
    (strlen(end($input)) *5) -1,
    (count($input) *5) -1
);
$pathFinder->findPath();

echo PHP_EOL;
echo PHP_EOL;
echo "Part2: " . $pathFinder->finalRisk();
echo " (" . microtime(true) - $time . "s)";
echo PHP_EOL;

// $pathFinder->printMap();


class AStar
{
    protected array $nodeMap    = [];
    protected array $finalPath  = [];
    protected int $visitedNodes = 0;
    protected int $mapHeight = 0;
    protected int $mapWidth = 0;
    protected NodeHeap $openSet;
    protected PathNode $startNode;
    protected PathNode $endNode;

    protected int $updateTicker = 50;
    protected int $mapSliceSize = 104;
    protected bool $showProgress = true;
    protected bool $drawMapProgress = true;

    public function __construct(array $input, )
    {
        $this->buildMap($input);

        $this->openSet = new NodeHeap();
    }

    protected function buildMap(array $input): void
    {
        foreach ($input as $y => $row) {
            $row = str_split(trim($row));
            foreach ($row as $x => $risk) {
                $this->nodeMap[$y][$x] = new PathNode($x, $y, $risk);
            }
        }

        $this->mapHeight = $y+1;
        $this->mapWidth = $x+1;
    }

    public function findPath(): bool
    {
        if (empty($this->startNode) || empty($this->endNode)) {
            throw new Exception("Start and/or End coordinates not set");
        }

        $this->startNode->gCost = 0;
        $this->startNode->hCost = abs($this->endNode->x - $this->startNode->x) + abs($this->endNode->y - $this->startNode->y);

        $this->openSet->insert($this->startNode);
        $i = 0;
        while ($curentNode = $this->openSet->extract()) {
            if (!$curentNode->visited) {
                $this->visitedNodes++;
            }
            $curentNode->visited = true;
            $curentNode->willVisit = false;

            if ($curentNode == $this->endNode) {
                break;
            }


            $topNode    = $this->nodeMap[$curentNode->y -1][$curentNode->x] ?? null;
            $leftNode   = $this->nodeMap[$curentNode->y][$curentNode->x -1] ?? null;
            $rightNode  = $this->nodeMap[$curentNode->y][$curentNode->x +1] ?? null;
            $bottomNode = $this->nodeMap[$curentNode->y +1][$curentNode->x] ?? null;

            foreach ([$topNode, $leftNode, $rightNode, $bottomNode] as $node) {
                if (!$node) {
                    continue;
                }

                $newGcost = $curentNode->gCost + $node->risk;
                $newHcost = abs($this->endNode->x - $node->x) + abs($this->endNode->y - $node->y);

                $tempNode = new PathNode(0, 0, 0);
                $tempNode ->gCost = $newGcost;
                $tempNode ->hCost = $newHcost;

                if ($node->visited AND $node->fCost() <= $tempNode->fCost()) {
                    continue;
                }
    
                if (!$node->willVisit || $node->fCost() > $tempNode->fCost()) {
                    $node->gCost  = $newGcost;
                    $node->hCost  = $newHcost;
                    $node->parent = $curentNode;

                    if (!$node->willVisit) {
                        $this->openSet->insert($node);
                        $node->willVisit = true;
                    }
                }
            }

            
            if ($this->showProgress && $i % $this->updateTicker == 0){
                $this->updateProgress($curentNode);
            }
            $i++;
        }

        if ($this->endNode->parent == null) {
            return false;
        }

        return true;
    }

    public function finalRisk(): int
    {
        $this->buildPath();

        $risk = 0;

        foreach ($this->finalPath as $node) {
            if ($node == $this->startNode) {
                break;
            }
    
            $risk += $node->risk;
        }

        return $risk;
    }

    public function printMap(): void
    {
        $GRAY="\033[1;30m";
        $RED="\033[1;31m";
        $GREEN="\033[0;32m";
        $WHITE="\033[1;37m";
        $NC="\033[0m"; # No Color

        if (isset($this->endNode) AND isset($this->endNode->parent)) {
            $this->buildPath();
        }

        foreach ($this->nodeMap as $row) {
            echo  $GRAY;
            foreach ($row as $node) {
                $risk = $node->risk;
                //$risk = str_pad($node->fCost(), 3, " ", STR_PAD_LEFT);
                $toPrint = $risk;
                if ($node->visited) {
                    //$toPrint = $RED . $risk . $GRAY;
                }

                if ($node->willVisit) {
                    //$toPrint = $GREEN . $risk . $GRAY;
                }

                if (in_array($node, $this->finalPath)) {
                    $toPrint = $WHITE . $risk . $GRAY;
                }
                echo $toPrint;
            }
            echo PHP_EOL;
        }
        echo $NC;
        echo PHP_EOL;
    }

    public function updateProgress($node): void
    {
        //return;
        $percentage = ($this->visitedNodes *100) / ($this->mapHeight * $this->mapWidth);
        //echo "\r".$percentage . "%";
        echo PHP_EOL;
        echo $percentage . "%". PHP_EOL;
        
        if ($this->drawMapProgress) {
            $this->printMapSlice($node->x, $node->y, $this->mapSliceSize);

            echo chr(27) . "[0G";
            echo chr(27) . "[" . $this->mapSliceSize+2 . "A";
        }
    }

    public function printMapSlice($x, $y, $size): void
    {
        $GRAY="\033[1;30m";
        $RED="\033[1;31m";
        $GREEN="\033[0;32m";
        $WHITE="\033[1;37m";
        $NC="\033[0m"; # No Color

        if (isset($this->endNode) AND isset($this->endNode->parent)) {
            $this->buildPath();
        }

        $size -= 4;
        $sizeYhalf = floor($size/2);
        $sizeXhalf = floor($size/2)*3;

        if ($sizeXhalf*2+1 > $this->mapWidth) {
            $sizeXhalf = $this->mapWidth/2 ;
        }

        if ($y-$sizeYhalf < 0) {
            $y = $sizeYhalf;
        }
        if ($x-$sizeXhalf < 0) {
            $x = $sizeXhalf;
        }

        if ($y+$sizeYhalf > $this->mapHeight-1) {
            $y = $this->mapHeight-$sizeYhalf-1;
        }
        if ($x+$sizeXhalf >= $this->mapWidth-1) {
            $x = $this->mapWidth-$sizeXhalf-1;
        }

        echo PHP_EOL;
        echo "\r   ";
        for ($mapTopX = $x-$sizeXhalf; $mapTopX <= $x+$sizeXhalf;){
            if ($mapTopX % 10 == 0) {
                echo $WHITE . $mapTopX;
                $mapTopX += strlen($mapTopX);
            } else {
                echo " ";
                $mapTopX++;
            }
        }
        echo PHP_EOL;
        echo  $GRAY;
        for ($mapY = $y-$sizeYhalf; $mapY <= $y+$sizeYhalf; $mapY++){
            echo $WHITE . str_pad($mapY, 3, " ", STR_PAD_RIGHT) . $GRAY;
            for ($mapX = $x-$sizeXhalf; $mapX <= $x+$sizeXhalf; $mapX++){
                if (empty($this->nodeMap[$mapY][$mapX])) {
                    echo " ";
                    continue;
                }

                $node = $this->nodeMap[$mapY][$mapX];

                $risk = $node->risk;
                //$risk = str_pad($node->fCost(), 3, " ", STR_PAD_LEFT);
                $toPrint = $risk;
                if ($node->visited) {
                    $toPrint = $RED . $risk . $GRAY;
                }

                if ($node->willVisit) {
                    $toPrint = $GREEN . $risk . $GRAY;
                }

                if (in_array($node, $this->finalPath)) {
                    $toPrint = $WHITE . $risk . $GRAY;
                }
                echo $toPrint;
            }
            echo PHP_EOL;
        }
        echo $NC;
        echo PHP_EOL;
    }

    public function buildPath(): void
    {
        $this->finalPath = [];
        if (!$this->endNode || !$this->endNode->parent) {
            throw new Exception("No Path Found");
        }

        $node = $this->endNode;

        do {
            $this->finalPath[] = $node;
        } while ($node = $node->parent);
    }

    public function setStartCoordinates(int $x, int $y): void
    {
        if (empty($this->nodeMap[$y][$x])) {
            throw new Exception("Start coordinates not on map");
        }

        $this->startNode = $this->nodeMap[$y][$x];
    }

    public function setEndCoordinates(int $x, int $y): void
    {
        if (empty($this->nodeMap[$y][$x])) {
            throw new Exception("End coordinates not on map");
        }

        $this->endNode = $this->nodeMap[$y][$x];
    }

}

class AStar2  extends AStar
{
    protected int $updateTicker = 1000;
    protected int $mapSliceSize = 500;
    protected bool $showProgress = false;
    protected bool $drawMapProgress = false;

    public function buildMap(array $input): void
    {
        $inputHeight = count($input);
        $inputWidth  = strlen(trim($input[0]));

        for ($i = 0; $i < 5; $i++) {
            for ($p = 0; $p < 5; $p++) {
                foreach ($input as $y => $row) {
                    $row = str_split(trim($row));
                    foreach ($row as $x => $risk) {
                        $newX = ($i*$inputWidth) + $x;
                        $newY = ($p*$inputHeight) + $y;
                        $risk = ($i+$p) + $risk;
                        $risk = ($risk > 9)? $risk%9 : $risk;

                        $this->nodeMap[$newY][$newX] = new PathNode($newX, $newY, $risk);
                    }
                }
            }
        }

        $this->mapHeight = $newY + 1;
        $this->mapWidth = $newX + 1;

    }
}

class PathNode
{
    public int $x;
    public int $y;
    public int $risk;
    public int $gCost; //distance from start
    public int $hCost; //distance to end 
    public int $fCost; //gCost + hCost
    public bool $visited = false;
    public bool $willVisit = false;
    public ?PathNode $parent = null;

    public function __construct(int $x, int $y, int $risk)
    {
        $this->x    = $x;
        $this->y    = $y;
        $this->risk = $risk;
    }

    public function fCost(): ?int
    {
        if (!isset($this->gCost) || !isset($this->hCost)) {
            return null;
        }

        return $this->gCost + $this->hCost;
    }
}

class NodeHeap
{
    protected array $heap = [];
    protected $compareFunction = null;

    public function setCompare($func): void
    {
        $this->compareFunction = $func;
    }

    public function insert($item): void
    {
        $this->heap[] = $item;
        $place = count($this->heap)-1;
        $parent = floor($place/2);

        while ($place >0 AND $this->compare($this->heap[$place], $this->heap[$parent]) <= 0) {
            list($this->heap[$place], $this->heap[$parent]) = [$this->heap[$parent], $this->heap[$place]];
            $place = $parent;
            $parent = floor($place / 2);
        }
    }

    public function extract()
    {
        if (empty($this->heap)) {
            return false;
        }

        $root = array_shift($this->heap);

        if (!empty($this->heap)) {
            $last = array_pop($this->heap);
            array_unshift($this->heap, $last);

            $this->adjust(0);
        }
        return $root;
    }

    protected function adjust($node)
    {
        if (((2 * $node) + 1) <= count($this->heap) - 1) {
            $left  = (2 * $node) + 1;
            $right = (2 * $node) + 2;

            if (
                (isset($this->heap[$left]) AND $this->compare($this->heap[$node], $this->heap[$left]) > 0) ||
                (isset($this->heap[$right]) AND $this->compare($this->heap[$node], $this->heap[$right]) > 0 )
            ) {
                if (isset($this->heap[$left]) && isset($this->heap[$right])) {
                    $newPosition = ($this->compare($this->heap[$left], $this->heap[$right]) < 0) ? $left : $right;
                } else if (isset($this->heap[$left])) {
                    $newPosition = $left; // left child only
                } else {
                    $newPosition = $right; // right child only
                }

                list($this->heap[$node], $this->heap[$newPosition]) = [$this->heap[$newPosition], $this->heap[$node]];
                $this->adjust($newPosition);
            }
        }
    }

    public function contains($item): bool
    {
        return (in_array($item, $this->heap));
    }

    protected function compare($a, $b): int
    {
        if ($a->fCost() == $b->fCost()) {
            return $a->hCost <=> $b->hCost;
        }

        return $a->fCost() <=> $b->fCost();
    }

    public function size(): int
    {
        return count($this->heap);
    }

    public function peek()
    {
        return $this->heap[0];
    }

}