<?php

use App\Http\Controllers\CarController;
use App\Http\Controllers\OwnerController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Auth::routes();

Route::get('/', function () {
    return redirect()->route('owners.index');
});

Route::get('/home', function () {
    return redirect()->route('owners.index');
})->middleware('auth')->name('home');

Route::middleware('auth')->group(function () {
    Route::resource('owners', OwnerController::class);
    Route::resource('cars', CarController::class);
});
