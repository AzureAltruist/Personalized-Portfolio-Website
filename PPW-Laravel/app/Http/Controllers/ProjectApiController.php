<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProjectApiController extends Controller
{
    // Index - Display all resources (GET /api/projects)
    public function index(): JsonResponse
    {
        return response()->json(Project::all(), 200);
    }

    // Create - Create a new resource (POST /api/projects)
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title'   => 'required|string|max:255',
            'lang'    => 'required|string',
            'status'  => 'required|string',
            'started' => 'required|date',
            'repo'    => 'nullable|url',
            'desc'    => 'required|string|min:10',
        ]);

        $project = Project::create($validated);

        return response()->json($project, 201);
    }

    // Read - Retrieve one resource (GET /api/projects/{project})
    public function show(Project $project): JsonResponse
    {
        return response()->json($project, 200);
    }

    // Update - Update one resource (PUT/PATCH /api/projects/{project})
    public function update(Request $request, Project $project): JsonResponse
    {
        $validated = $request->validate([
            'title'   => 'sometimes|required|string|max:255',
            'lang'    => 'sometimes|required|string',
            'status'  => 'sometimes|required|string',
            'started' => 'sometimes|required|date',
            'repo'    => 'nullable|url',
            'desc'    => 'sometimes|required|string|min:10',
        ]);

        $project->update($validated);

        return response()->json($project, 200);
    }

    // Delete - Delete one resource (DELETE /api/projects/{project})
    public function destroy(Project $project): JsonResponse
    {
        $project->delete();

        return response()->json(['message' => 'Project deleted successfully.'], 200);
    }
}