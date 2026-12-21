<?php

namespace App\Http\Controllers;

use App\Services\Calculatrice;
use Illuminate\View\View;

class SommeController extends Controller
{
    public function calculer(Calculatrice $calculatrice, ?int $x = null, ?int $y = null): View
    {
        $x ??= 5;
        $y ??= 6;

        return view('somme', [
            'x' => $x,
            'y' => $y,
            'somme' => $calculatrice->additionner($x, $y),
        ]);
    }
}
