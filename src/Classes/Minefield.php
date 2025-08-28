<?php

namespace Classes;

class Minefield 
{
    private array $field = [];

    public function __construct(int $fieldSize)
    {
        for ($i = 0; $i < $fieldSize; $i++) {

            $row = [];
            for ($j = 0; $j < $fieldSize; $j++) {
                $row[] = !rand(0, 10) ? true : false;
            }

            $this->field[] = $row;
        }
    }

    public function checkMine(array $coordinates): bool
    {
        ['x' => $x, 'y' => $y] = $coordinates;

        if ($this->field[$x][$y]) {
            $this->field[$x][$y] = false;
            return true;
        }

        return false;
    }
}