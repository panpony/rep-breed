<?php

use App\Http\Controllers\CreatureController;
use Illuminate\Support\Facades\Route;
use App\Models\Creature;

Route::get('/', function () {
    return view('home', [
        'creatures' => Creature::latest()->get(),
    ]);
})->name('home');
Route::resource('creatures', CreatureController::class)
    ->only(['index', 'create', 'store', 'show']);


Route::resource('creatures', CreatureController::class)->only([
  'index', 'create', 'store', 'show'
]);

// いったんダミー（後で実装）
Route::view('/logs', 'placeholder')->name('logs');
Route::view('/settings', 'placeholder')->name('settings');
