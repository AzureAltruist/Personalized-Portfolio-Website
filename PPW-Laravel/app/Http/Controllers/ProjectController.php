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

    // Store a newly created project in storage
    public function store(Request $request)
    {
         // 1. Validate incoming form data
        $validated = $request->validate([
            'title'   => 'required|string|max:255',
            'lang'    => 'required|string',
            'status'  => 'required|string',
            'started' => 'required|date',
            'repo'    => 'nullable|url',
            'desc'    => 'required|string|min:10',
        ]);
        // 2. Create the project in the database
        Project::create($validated);
        // 3. Redirect back to admin page with success message
        return redirect('/projects/admin')->with('success', 'Project created successfully!');
    }

    // Remove specific project from storage
    public function destroy(Project $project)
    {
        // Delete the record from SQLite
        $project->delete();

        // Redirect back to admin with success message
        return redirect('/projects/admin')->with('success', 'Project deleted successfully!');
    }
}
