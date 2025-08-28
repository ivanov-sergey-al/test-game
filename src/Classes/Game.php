<?php

namespace Classes;

use Interfaces\CanWalk;
use Interfaces\CanDrive;

class Game 
{
    const FIELD_SIZE = 10;

    private Minefield $minefield;
    private array $units = [];

    public function __construct() 
    {
        $this->minefield = new Minefield(self::FIELD_SIZE);

        $this->createCannonsAndSoldier();
        $this->createUnits(APC::class, 3);
        $this->createUnits(Tank::class, 2);
    }

    private function createCannonsAndSoldier(): void
    {
        for ($i = 0; $i < 2; $i++) {
            $cannon = new Cannon(self::FIELD_SIZE);
            $cannon->load(new Soldier(self::FIELD_SIZE));
            $cannon->load(new Soldier(self::FIELD_SIZE));
            $this->units[] = $cannon;
        }
    }

    private function createUnits(string $constructor, int $amount): void
    {
        for ($i = 0; $i < $amount; $i++) {
            $this->units[] = new $constructor(self::FIELD_SIZE);
        }
    }

    public function start(): void
    {
        for ($i = 1; $i < self::FIELD_SIZE; $i++) {
            $this->update();
        }

        if ($this->checkWin()) {
            echo 'Win'.PHP_EOL;
        } else {
            echo 'Lose'.PHP_EOL;
        }
    }

    private function update(): void
    {
        foreach ($this->units as $key => $unit) {

            if ($this->minefield->checkMine($unit->getCoordinates())) {
                $unit->delete();
                unset($this->units[$key]);
            }

            if ($unit instanceof CanWalk) {
                $unit->walk();
            } else if ($unit instanceof CanDrive) {
                $unit->drive();
            }
        }
    }

    private function checkWin(): bool
    {
        $countTanks = 0;
        $countSoldier = 0;

        foreach ($this->units as $unit) {
            if ($unit instanceof Tank) {
                $countTanks++;
            } else if ($unit instanceof Cannon) {
                $countSoldier += 2;
            }
        }

        return $countTanks == 2 || $countSoldier == 4;
    }
}