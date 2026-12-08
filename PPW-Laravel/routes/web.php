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

// Guest only ROUTES (or non-logged users)
Route::middleware('guest')->group(function () {
    Route::get('register', [RegisterController::class, 'create'])->name('register');
    Route::post('register', [RegisterController::class, 'store']);

    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store']);
});

// Authenticated only ROUTES (or logged users)
Route::middleware('auth')->group(function () {
    // Admin creation page
    Route::get('/projects/admin', [ProjectController::class, 'create'])->name('projects.admin');

    // Resources operations (Store, update, delete and such)
    Route::post('/projects', [ProjectController::class, 'store']);
    Route::put('/projects/{project}', [ProjectController::class, 'update']);
    Route::delete('/projects/{project}', [ProjectController::class, 'destroy']);

    // Logout
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
});

// Partial view for projects list (AJAX)
Route::get('/projects/partial', [ProjectController::class, 'partial']);

// Return all projects in JSON format (for API purpose)
Route::get('/projects/json', [ProjectController::class, 'json']);

// Show a specific project
Route::get('/projects/{project}', [ProjectController::class, 'show']);