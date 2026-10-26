<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;

class ProjectController extends Controller
{
    // Display listing  of all projects.

    public function index()
    {
        $projects = Project::all();

        return view('projects.index', [
            'projects' => $projects
        ]);
    }

    // Show the form for making/editting new projects (admin page).
    public function create()
    {
        $projects = Project::all();

        return view('projects.admin', [
            'projects' => $projects
        ]);
    }

    // Display specific project.
    public function show(Project $project)
    {
        return view('projects.show', [
            'project' => $project
        ]);
    }
}
