<?php

namespace App\Http\Controllers;

use App\Http\Requests\MilestoneTaskStoreRequest;
use App\Http\Requests\MilestoneTaskUpdateRequest;
use App\Models\Milestone;
use App\Models\MilestoneTask;
use Illuminate\Support\Facades\Gate;

class MilestoneTaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(string $project, string $milestone)
    {
        $milestoneModel = Milestone::where('project_id', $project)->findOrFail($milestone);
        Gate::authorize('view', $milestoneModel);

        $tasks = MilestoneTask::whereHas('milestoneUser', fn ($query) => $query->where('milestone_id', $milestoneModel->id))->get();

        return response()->json(['success' => true, 'data' => $tasks]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(string $project, string $milestone, MilestoneTaskStoreRequest $request)
    {
        $milestoneModel = Milestone::where('project_id', $project)->findOrFail($milestone);
        Gate::authorize('create', [MilestoneTask::class, $milestoneModel]);

        $task = MilestoneTask::create($request->validated());

        return response()->json(['success' => true, 'data' => $task], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $project, string $milestone, string $task)
    {
        $taskModel = $this->findScopedTask($milestone, $task);
        Gate::authorize('view', $taskModel);

        return response()->json(['success' => true, 'data' => $taskModel]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(string $project, string $milestone, string $task, MilestoneTaskUpdateRequest $request)
    {
        $taskModel = $this->findScopedTask($milestone, $task);
        Gate::authorize('update', $taskModel);
        $taskModel->update($request->validated());

        return response()->json(['success' => true]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $project, string $milestone, string $task)
    {
        $taskModel = $this->findScopedTask($milestone, $task);
        Gate::authorize('delete', $taskModel);
        $taskModel->delete();

        return response()->json(['success' => true], 204);
    }

    private function findScopedTask(string $milestone, string $task): MilestoneTask
    {
        return MilestoneTask::whereHas('milestoneUser', fn ($query) => $query->where('milestone_id', $milestone))
            ->findOrFail($task);
    }
}
