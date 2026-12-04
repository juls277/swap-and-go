<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ItemController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function(){
    return view('dashboard');
})->middleware('auth')->name('dashboard');

Route::get('/items/create', [ItemController::class, 'create'])
    ->middleware('auth')
    ->name('items.create');

Route::post('/items', [ItemController::class,'store'])
    ->middleware('auth')
    ->name('items.store');