<?php

use Illuminate\Support\Facades\Route;

// Home page
Route::get('/', function () {
    return view('home');
});

// Projects index (list of all projects)
Route::get('/projects', function() {
    return view('projects.index');
});

// Create project form (admin page)
Route::get('/projects/admin', function() {
    return view('projects.admin');
});