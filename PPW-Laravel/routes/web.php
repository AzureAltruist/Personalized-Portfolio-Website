<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\LoginController;


// Home page
Route::get('/', function () {
    return view('home');
});

// Projects index (list of all projects)
Route::get('/projects', [ProjectController::class, 'index']);

// Create project form (admin page)
Route::get('/projects/admin', [ProjectController::class, 'create']);

Route::get('/projects/{project}', [ProjectController::class, 'show']);


Route::post('/projects', [ProjectController::class, 'store']);

Route::delete('/projects/{project}', [ProjectController::class, 'destroy']);

Route::put('/projects/{project}', [ProjectController::class, 'update']);

// Route for registration
Route::get('/register', [RegisterController::class,'create'])->name('register');
Route::post('/register', [RegisterController::class,'store']);

// Routes for login
Route::get('/login', [LoginController::class,'create'])->name('login')->middleware('guest');
Route::post('/login', [LoginController::class,'store'])->middleware('guest');
Route::post('/logout', [LoginController::class,'destroy'])->name('logout')->middleware('auth');