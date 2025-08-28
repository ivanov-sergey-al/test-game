<?php

namespace Classes;

abstract class Unit 
{
    protected int $x;
    protected int $y;

    public function __construct(int $fieldSize)
    {
        $this->x = rand(0, $fieldSize - 1);
        $this->y = 0;
    }

    public function getCoordinates(): array
    {
        return ['x' => $this->x, 'y' => $this->y];
    }

    public function delete(): void
    {
    
    }
}