<?php

namespace App\Http\Controllers;

use App\Http\Requests\MilestoneStoreRequest;
use App\Http\Requests\MilestoneUpdateRequest;
use App\Models\Milestone;
use App\Models\Project;
use Illuminate\Support\Facades\Gate;

class MilestoneController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(string $project)
    {
        $projectModel = Project::findOrFail($project);
        Gate::authorize('view', $projectModel);

        return response()->json(['success' => true, 'data' => $projectModel->milestones()->get()]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(string $project, MilestoneStoreRequest $request)
    {
        $projectModel = Project::findOrFail($project);
        Gate::authorize('create', [Milestone::class, $projectModel]);
        $milestone = $projectModel->milestones()->create($request->validated());

        return response()->json(['success' => true, 'data' => $milestone], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $project, string $milestone)
    {
        $milestoneModel = Milestone::where('project_id', $project)->findOrFail($milestone);
        Gate::authorize('view', $milestoneModel);

        return response()->json(['success' => true, 'data' => $milestoneModel]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(string $project, string $milestone, MilestoneUpdateRequest $request)
    {
        $milestoneModel = Milestone::where('project_id', $project)->findOrFail($milestone);
        Gate::authorize('update', $milestoneModel);
        $milestoneModel->update($request->validated());

        return response()->json(['success' => true]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $project, string $milestone)
    {
        $milestoneModel = Milestone::where('project_id', $project)->findOrFail($milestone);
        Gate::authorize('delete', $milestoneModel);
        $milestoneModel->delete();

        return response()->json(['success' => true], 204);
    }
}
