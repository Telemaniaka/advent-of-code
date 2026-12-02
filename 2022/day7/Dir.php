<?php 
class Dir extends fsNode
{
    public const TYPE = 1;

    public Dir $parent;
    public array $contents;

    public function addNode(fsNode $node) {
        if ($node->type == Dir::TYPE) {
            $node->parent = $this;
        }
        $this->contents[$node->name] = $node;
        $this->addSize($node->size);
    }

    public function addSize($size)
    {
        $this->size += $size;
        if (!empty($this->parent)) {
            $this->parent->addSize($size);
        }
    }
}