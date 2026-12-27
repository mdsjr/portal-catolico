<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CandleController;

Route::get('/', function () {
    return view('home');
});


Route::post('/velas', [CandleController::class, 'store']);