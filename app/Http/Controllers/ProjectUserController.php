<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProjectUserStoreRequest;
use App\Models\Project;
use App\Services\ProjectUserService;
use Illuminate\Support\Facades\Gate;

class ProjectUserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(string $project, ProjectUserService $service)
    {
        $projectModel = Project::findOrFail($project);
        Gate::authorize('view', $projectModel);
        $users = $service->getUsers($project);

        return response()->json(['success' => true, 'data' => $users]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(string $project, ProjectUserStoreRequest $request, ProjectUserService $service)
    {
        Gate::authorize('update', Project::findOrFail($project));
        $validated = $request->validated();
        $service->assignUser($project, $validated['user_id'], $validated);

        return response()->json(['success' => true], 201);
    }

    /**
     * Display the specified resource.
     */
    // public function show(ProjectUser $projectuser)
    // {
    //     //
    // }

    /**
     * Update the specified resource in storage.
     */
    // public function update(Request $request, ProjectUser $projectuser)
    // {
    //     //
    // }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $project, string $worker, ProjectUserService $service)
    {
        Gate::authorize('update', Project::findOrFail($project));
        $service->removeUser($project, $worker);

        return response()->json(['success' => true], 204);
    }
}
