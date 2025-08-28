<?php

namespace Classes;

use Interfaces\Shootable;
use Interfaces\CanWalk;
use Traits\WalkTrait;

class Soldier extends Unit implements Shootable, CanWalk
{
    use WalkTrait;
    
    public function shoot(): void 
    {
        echo 'shot';
    }
}