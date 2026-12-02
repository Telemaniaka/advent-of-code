<?php 
require_once('Solver.php');

abstract class fsNode
{
    public readonly int $type;
    public int $size = 0;

    public function __construct(
        public string $name
    ){
        $this->type = static::TYPE;
    }
}