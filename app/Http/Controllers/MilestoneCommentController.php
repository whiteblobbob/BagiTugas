<?php

namespace App\Http\Controllers;

use App\Http\Requests\MilestoneCommentStoreRequest;
use App\Models\Milestone;
use App\Models\MilestoneComment;
use Illuminate\Support\Facades\Gate;

class MilestoneCommentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(string $project, string $milestone)
    {
        $milestoneModel = Milestone::where('project_id', $project)->findOrFail($milestone);
        Gate::authorize('view', $milestoneModel);

        return response()->json(['success' => true, 'data' => $milestoneModel->comments()->with('user')->get()]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(string $project, string $milestone, MilestoneCommentStoreRequest $request)
    {
        $milestoneModel = Milestone::where('project_id', $project)->findOrFail($milestone);
        Gate::authorize('create', [MilestoneComment::class, $milestoneModel]);
        $comment = $milestoneModel->comments()->create([
            'user_id' => $request->user()->getKey(),
            ...$request->validated(),
        ]);

        return response()->json(['success' => true, 'data' => $comment], 201);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $project, string $milestone, string $comment)
    {
        $commentModel = MilestoneComment::whereHas('milestone', fn ($query) => $query
            ->whereKey($milestone)
            ->where('project_id', $project)
        )->findOrFail($comment);
        Gate::authorize('delete', $commentModel);
        $commentModel->delete();

        return response()->json(['success' => true], 204);
    }
}
