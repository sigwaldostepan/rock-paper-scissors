<?php

use App\Http\Controllers\GameController;
use Illuminate\Support\Facades\Route;

Route::get('/', [GameController::class, 'index'])->name('home');

Route::post('/start', [GameController::class, 'start'])->name('game.start');

Route::get('/play', [GameController::class, 'play'])->name('game.play');

Route::post('/move', [GameController::class, 'move'])->name('game.move');

Route::get('/win', [GameController::class, 'win'])->name('game.win');

Route::get('/lose', [GameController::class, 'lose'])->name('game.lose');

Route::get('/history', [GameController::class, 'history'])->name('game.history');

Route::post('/restart', [GameController::class, 'restart'])->name('game.restart');
