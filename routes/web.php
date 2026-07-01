<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

Route::get('/login', [AuthController::class, 'login']);
Route::post('/login', [AuthController::class, 'authenticate']);

Route::get('/', [PublicController::class, 'index']);


Route::middleware(['auth'])->group(function(){
    Route::get('/dashboard', function () {
        return view('pages.dashboard');
    });
});
