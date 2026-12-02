<?php 
require_once('Solver.php');
require_once('day7/bootstrap.php');

class Day7Solver extends Solver
{
    private fsNode $rootNode;
    private fsNode $pwd;

    public function __construct($file)
    {
        parent::__construct($file);

        $this->rootNode = new Dir('/');
        $this->pwd = $this->rootNode;

        $this->buildFilesystem();
    }

    private function buildFilesystem(): void
    {
        while ($line = $this->readLine()) {
            switch(substr($line, 0, 1)) {
                case '$':
                    $commandLine = explode(' ', $line);
                    if ($commandLine[1] == 'cd') {
                        $this->cdCommand($commandLine[2]);
                    }
                    break;
                case 'd': //dir
                    list($type, $name) = explode(' ', $line);
                    if (!isset($this->pwd->contents[$name])) {
                        $this->pwd->addNode(new Dir($name));
                    }
                    break;
                default: //dir
                    list($size, $name) = explode(' ', $line);
                    $file = new File($name);
                    $file->size = $size;
                    $this->pwd->addNode($file);
            }
        }
    }

    public function solvePart1()
    {
        $totalSize = 0;
        $smallerDirs = $this->getSubfoldersSmallerThan($this->rootNode, 100000);
        foreach ($smallerDirs as $dir) {
            $totalSize += $dir->size;
        }
        return $totalSize;
    }

    public function solvePart2()
    {
        $totalSize = 70000000;
        $freeSpace = $totalSize - $this->rootNode->size;
        $neededSpace = 30000000 - $freeSpace;

        $biggerDirs = $this->getSubfoldersBiggerThan($this->rootNode, $neededSpace);

        usort($biggerDirs, function($a, $b) { return $a->size <=> $b->size;});

        return $biggerDirs[0]->size;

    }

    private function cdCommand($folder)
    {
        if ($folder == '/') {
            $this->pwd = $this->rootNode;
            return;
        }

        if ($folder == '..') {
            $this->pwd = $this->pwd->parent;
            return;
        }

        if (!isset($this->pwd->contents[$folder])) {
            print_r($this->pwd);
            throw new Exception('dir not found: ' . $folder);
        }

        $this->pwd = $this->pwd->contents[$folder];
    }

    private function getSubfoldersSmallerThan(Dir $dir, $size)
    {
        $list = [];
        foreach ($dir->contents as $node) {
            if ($node->type != Dir::TYPE) {
                continue;
            }
            
            if ($node->size <= $size) {
                $list[] = $node;
            }
            array_push($list, ...$this->getSubfoldersSmallerThan($node, $size));
        }
        return $list;
    }

    private function getSubfoldersBiggerThan(Dir $dir, $size)
    {
        $list = [];
        foreach ($dir->contents as $node) {
            if ($node->type != Dir::TYPE) {
                continue;
            }
            
            if ($node->size >= $size) {
                $list[] = $node;
            }
            array_push($list, ...$this->getSubfoldersBiggerThan($node, $size));
        }
        return $list;
    }

}



$solver = new Day7Solver('./day7-input.txt');
$answer1 = $solver->solvePart1();

echo 'Part 1: ' . $answer1;
echo PHP_EOL;

$answer2 = $solver->solvePart2();
echo 'Part 2: ' . $answer2;
