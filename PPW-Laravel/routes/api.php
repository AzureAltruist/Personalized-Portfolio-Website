<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProjectApiController;

Route::apiResource('projects', ProjectApiController::class);