<?php

namespace Traits;

trait DriveTrait
{
    public function drive(): bool 
    {
        $this->y++;

        return true;
    }
}