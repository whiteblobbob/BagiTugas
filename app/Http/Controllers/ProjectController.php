<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProjectStoreRequest;
use App\Http\Requests\ProjectUpdateRequest;
use App\Models\Project;
use App\Services\ProjectService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, ProjectService $projectService)
    {
        $projects = $projectService->getProjects(15, $request->user())->items();

        return response()->json(['success' => true, 'data' => $projects]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ProjectStoreRequest $request, ProjectService $projectService)
    {
        Gate::authorize('create', Project::class);
        $project = $projectService->createProject($request->validated());

        return response()->json(['success' => true, 'data' => $project], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id, ProjectService $projectService)
    {
        $project = $projectService->getProject($id);

        if (! $project) {
            return response()->json(['success' => false, 'message' => 'Project not found'], 404);
        }

        Gate::authorize('view', $project);

        return response()->json(['success' => true, 'data' => $project]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ProjectUpdateRequest $request, string $id, ProjectService $projectService)
    {
        $project = $projectService->getProject((int) $id);
        abort_unless($project, 404);
        Gate::authorize('update', $project);
        $projectService->updateProject($id, $request->validated());

        return response()->json(['success' => true]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id, ProjectService $projectService)
    {
        $project = $projectService->getProject((int) $id);
        abort_unless($project, 404);
        Gate::authorize('delete', $project);
        $projectService->deleteProject($id);

        return response()->json(['success' => true], 204);
    }
}
