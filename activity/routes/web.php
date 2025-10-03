<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\HelloController;

Route::get('/', function () {

    return view('welcome');

});

// Add this new route

Route::get('/hello', [HelloController::class, 'index']);