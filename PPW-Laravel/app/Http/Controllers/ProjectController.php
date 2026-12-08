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

    // Display partial view of all projects (for AJAX reload).
    public function partial()
    {
        $projects = Project::all();

        return view('projects._list', [
            'projects' => $projects
        ]);
    }

    // Function to return all projects in JSON format (for API purpose).
    public function json()
    {
        return response()->json(Project::all());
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
            'image'   => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);
        
        // 2. Check if a file was uploaded, store it, and add path to data.
        if ($request->hasFile('image')) {
            // Save in storage/app/public/projects
            $validated['image'] = $request->file('image')->store('projects', 'public');
        }
        
        // 3.Create the project in the database
        Project::create($validated);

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

    // Update/Edit specific Project from storage
    public function update(Request $request, Project $project)
    {
        $validated = $request->validate([
            'title'   => 'required|string|max:255',
            'lang'    => 'required|string',
            'status'  => 'required|string',
            'started' => 'required|date',
            'repo'    => 'nullable|url',
            'desc'    => 'required|string|min:10',
            'image'   => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('projects', 'public');
        }

        $project->update($validated);

        return redirect('/projects/admin')->with('success', 'Project updated successfully!');
    }
}
