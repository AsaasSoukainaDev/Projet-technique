<?php

namespace App\Http\Controllers;

class SommeController extends Controller
{
    public function calculer(int $x, int $y)
    {
        return view('somme', ['x' => $x, 'y' => $y, 'somme' => $x + $y]);
    }

   
}