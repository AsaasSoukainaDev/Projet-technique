<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SommeController;

Route::get('/somme/{x}/{y}', [SommeController::class, 'calculer'])
    ->whereNumber(['x', 'y']);

Route::view('/hello', 'hello', [
    'phpVersion' => PHP_VERSION,
    'laravelVersion' => app()->version(),
]);

Route::view('/', 'welcome');