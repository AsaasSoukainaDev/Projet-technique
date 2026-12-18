<?php

use App\Http\Controllers\SommeController;
use Illuminate\Support\Facades\Route;

Route::get('/somme/{x}/{y}', [SommeController::class, 'calculer'])
    ->whereNumber(['x', 'y']);


