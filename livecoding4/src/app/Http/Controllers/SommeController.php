<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SommeController extends Controller
{
    public function calculer(Request $request, ?int $x = null, ?int $y = null)
    {
        $x = $x ?? (int) $request->query('x', 0);
        $y = $y ?? (int) $request->query('y', 0);

        return view('somme', ['x' => $x, 'y' => $y, 'somme' => $x + $y]);
    }

   
}
