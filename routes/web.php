<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DogController;

Route::get('/', function(){
    return redirect('/dashboard');
});

Route::get('register', [AuthController::class,'showRegister'])->name('register');
Route::post('register', [AuthController::class,'register']);
Route::get('login', [AuthController::class,'showLogin'])->name('login');
Route::post('login', [AuthController::class,'login']);
Route::post('logout', [AuthController::class,'logout'])->name('logout');

Route::middleware('auth')->group(function(){
    Route::get('dashboard', [DogController::class,'dashboard'])->name('dashboard');
    Route::post('like', [DogController::class,'like'])->name('like');
    Route::post('unlike', [DogController::class,'unlike'])->name('unlike');
    Route::get('users', [DogController::class,'usersIndex'])->name('users.index');
    Route::get('profile/edit', [AuthController::class,'edit'])->name('profile.edit');
    Route::post('profile/update', [AuthController::class,'update'])->name('profile.update');
});

Route::get('api/breeds', [DogController::class,'breeds']);
Route::get('api/breed/{breed}/random', [DogController::class,'randomImage']);
