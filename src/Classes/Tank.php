<?php

namespace Classes;

use Interfaces\Shootable;
use Interfaces\CanDrive;
use Traits\DriveTrait;

class Tank extends Unit implements Shootable, CanDrive
{
    use DriveTrait;

    public function shoot(): void 
    {
        echo 'shot';
    }
}