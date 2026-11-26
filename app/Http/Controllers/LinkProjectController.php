<?php

namespace App\Http\Controllers;

use App\Http\Requests\LinkProjectStoreRequest;
use App\Models\LinkProject;
use App\Models\Project;
use Illuminate\Support\Facades\Gate;

class LinkProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(string $project)
    {
        $projectModel = Project::findOrFail($project);
        Gate::authorize('view', $projectModel);

        return response()->json(['success' => true, 'data' => $projectModel->links()->get()]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(string $project, LinkProjectStoreRequest $request)
    {
        $projectModel = Project::findOrFail($project);
        Gate::authorize('update', $projectModel);
        $link = $projectModel->links()->create($request->validated());

        return response()->json(['success' => true, 'data' => $link], 201);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $project, string $link)
    {
        $projectModel = Project::findOrFail($project);
        Gate::authorize('update', $projectModel);
        LinkProject::whereKey($link)->where('project_id', $projectModel->id)->delete();

        return response()->json(['success' => true], 204);
    }
}
