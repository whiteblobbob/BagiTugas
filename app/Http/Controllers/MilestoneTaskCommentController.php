<?php

namespace App\Http\Controllers;

use App\Http\Requests\MilestoneTaskCommentStoreRequest;
use App\Models\MilestoneTask;
use App\Models\MilestoneTaskComment;
use Illuminate\Support\Facades\Gate;

class MilestoneTaskCommentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(string $project, string $milestone, string $task)
    {
        $taskModel = $this->findScopedTask($milestone, $task);
        Gate::authorize('view', $taskModel);

        return response()->json(['success' => true, 'data' => $taskModel->comments()->with('user')->get()]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(string $project, string $milestone, string $task, MilestoneTaskCommentStoreRequest $request)
    {
        $taskModel = $this->findScopedTask($milestone, $task);
        Gate::authorize('create', [MilestoneTaskComment::class, $taskModel]);

        $comment = $taskModel->comments()->create([
            'user_id' => $request->user()->getKey(),
            ...$request->validated(),
        ]);

        return response()->json(['success' => true, 'data' => $comment], 201);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $project, string $milestone, string $task, string $comment)
    {
        $commentModel = MilestoneTaskComment::whereHas('task', fn ($query) => $query
            ->whereKey($task)
            ->whereHas('milestoneUser', fn ($query) => $query->where('milestone_id', $milestone))
        )->findOrFail($comment);
        Gate::authorize('delete', $commentModel);
        $commentModel->delete();

        return response()->json(['success' => true], 204);
    }

    private function findScopedTask(string $milestone, string $task): MilestoneTask
    {
        return MilestoneTask::whereHas('milestoneUser', fn ($query) => $query->where('milestone_id', $milestone))
            ->findOrFail($task);
    }
}
