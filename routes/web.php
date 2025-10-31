<?php

use App\Http\Controllers\CardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/cards', [CardController::class, 'index'])->name('cards.index');
Route::get('/cards/create', [CardController::class, 'create'])->name('cards.create');
Route::post('/cards/create', [CardController::class, 'store']);
Route::get('/cards/{card}', [CardController::class, 'show'])->name('cards.show');
Route::get('/cards/{card}/edit', [CardController::class, 'edit'])->name('cards.edit');
Route::patch('/cards/{card}/edit', [CardController::class, 'update']);
Route::delete('/cards/{card}', [CardController::class, 'destroy'])->name('cards.destroy');