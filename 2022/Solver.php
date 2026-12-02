<?php

abstract class Solver
{
    protected $fp;

    public function __construct($file)
    {
        $this->fp = fopen($file, "r");
        if (empty($this->fp)) {
            throw new Exception('Could not open File: ' . $file);
        }
    }

    abstract public function solvePart1();
    abstract public function solvePart2();

    protected function readLine(): ?string
    {
        $row = fgets($this->fp);
        if ($row === false) {
            return null;
        }

        return str_replace(["\n","\r"], '', $row);
    }

    protected function readChar(): ?string
    {
        $row = fgetc($this->fp);
        if ($row === false) {
            return null;
        }

        return $row;
    }

    protected function resetInput()
    {
        fseek($this->fp, 0);
    }

    public function __destruct()
    {
        fclose($this->fp);
    }
}