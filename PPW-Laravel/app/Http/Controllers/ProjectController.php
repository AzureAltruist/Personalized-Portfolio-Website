<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProjectController extends Controller
{
    // Display listing  of all projects.

    public function index()
    {
        return view('projects.index');
    }

    // Show the form for making/editting new projects (admin page).
    public function create()
    {
        return view('projects.admin');
    }
}
