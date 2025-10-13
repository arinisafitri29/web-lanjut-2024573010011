<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DasarBladeController;
use App\Http\Controllers\LogicController;
use App\Http\Controllers\PageController;

// Route Praktikum 1 Blade
Route::get('/dasar', [DasarBladeController::class, 'showData']);

// Route Praktikum 2 Blade
Route::get('/logic', [LogicController::class, 'show']);

// route praktikum3
Route::get('/admin', [PageController::class, 'admin']);
Route::get('/user', [PageController::class, 'user']);

// Route default Laravel
Route::get('/', function () {
    return view('welcome');
});
