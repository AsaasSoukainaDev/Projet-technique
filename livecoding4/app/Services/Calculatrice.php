<?php

namespace App\Services;

class Calculatrice
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function additionner(int $x, int $y): int
    {
        return $x + $y;
    }
}
