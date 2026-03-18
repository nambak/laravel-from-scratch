<?php

use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\IdeaController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('ideas');
});

Route::get('/ideas', [IdeaController::class, 'index']);
Route::get('/ideas/{idea}', [IdeaController::class, 'show']);
Route::get('/ideas/{idea}/edit', [IdeaController::class, 'edit']);
Route::put('/ideas/{idea}', [IdeaController::class, 'update']);

Route::get('/register', [RegisteredUserController::class, 'create']);
Route::post('/register', [RegisteredUserController::class, 'store']);

