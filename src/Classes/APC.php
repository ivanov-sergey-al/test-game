<?php

namespace Classes;

use Interfaces\CanDrive;
use Traits\DriveTrait;

class APC extends Unit implements CanDrive
{
    use DriveTrait;
    
    private ?Unit $item = null; 

    public function load(APCItem $item): bool 
    {
        if ($this->item) {
            return false;
        }

        $this->item = $item;

        return true;
    }

    public function unload(): ?APCItem 
    {
        $item = $this->item;
        $this->item = null;

        return $item;
    }

    public function drive(): bool 
    {
        $this->y++;

        return true;
    }
}