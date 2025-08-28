<?php

namespace Classes;

use Interfaces\Shootable;
use Interfaces\CanDrive;

class Cannon extends Unit implements Shootable, CanDrive
{
    const CREW_SIZE = 2;

    private array $crew = [];

    public function shoot(): void 
    {
        echo 'shot';
    }

    public function drive(): bool 
    {
        if (count($this->crew) < self::CREW_SIZE) {
            return false;
        }

        $this->y++;

        return true;
    }

    public function load(Soldier $soldier): bool 
    {
        if (count($this->crew) < self::CREW_SIZE) {
            $this->crew[] = $soldier;
            return true;
        }

        return false;
    }

    public function unload(): array 
    {
        $crew = $this->crew;
        $this->crew = [];

        return $crew;
    }

    public function delete(): void
    {
        foreach ($this->crew as $item) {
            $item->delete();
        }
    }
}