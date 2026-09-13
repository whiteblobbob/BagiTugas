<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProjectStoreRequest;
use App\Http\Requests\ProjectUpdateRequest;
use App\Services\ProjectService;

class ProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(ProjectService $projectService)
    {
        $projects = $projectService->getProjects(15)->items();
        return response()->json(["success" => true, "data" => $projects]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ProjectStoreRequest $request, ProjectService $projectService)
    {
        $project = $projectService->createProject($request->validated());
        return response()->json(["success" => true, "data" => $project], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id, ProjectService $projectService)
    {
        $project = $projectService->getProject($id);

        if (!$project)
        {
            return response()->json(["success" => false, 'message' => "Project not found"], 404);
        }

        return response()->json(["success" => true, "data" => $project]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ProjectUpdateRequest $request, string $id, ProjectService $projectService)
    {
        $projectService->updateProject($id, $request->validated());
        return response()->json(["success" => true]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id, ProjectService $projectService)
    {
        $projectService->deleteProject($id);
        return response()->json(["success" => true], 204);
    }
}
