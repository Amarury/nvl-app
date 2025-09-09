<?php

use App\Http\Controllers\GoldController;

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NvController;

Route::get('/', function () {
    return view('ded');
});



Route::post('/ded', [GoldController::class,'login'])->name('login.process');
Route::get('/pj',[NvController::class,'page'])->name('page');

