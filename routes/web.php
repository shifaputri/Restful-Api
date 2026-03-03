<?php

use Illuminate\Support\Facades\Route;
use App\Models\User;
use App\Http\Controllers\ScoreController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/cek-mongo', function () {
    $users = User::all();
    return $users;
});

Route::resource('/scores', ScoreController::class);