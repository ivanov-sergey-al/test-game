<?php

namespace Traits;

trait WalkTrait
{
    public function walk(): bool 
    {
        $this->y++;

        return true;
    }
}