<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProjectWorkerStoreRequest;
use App\Services\ProjectWorkerService;

class ProjectWorkerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(int $project, ProjectWorkerService $service)
    {
        $workers = $service->getWorkers($project);
        return response()->json(['success' => true, 'data' => $workers]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ProjectWorkerStoreRequest $request, ProjectWorkerService $service)
    {
        $validated = $request->validated();
        $service->assignWorker($validated['project_id'], $validated['worker_id']);

        return response()->json(['success' => true], 201);
    }

    /**
     * Display the specified resource.
     */
    // public function show(ProjectWorker $projectWorker)
    // {
    //     //
    // }

    /**
     * Update the specified resource in storage.
     */
    // public function update(Request $request, ProjectWorker $projectWorker)
    // {
    //     //
    // }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $project, int $worker, ProjectWorkerService $service)
    {
        $service->removeWorker($project, $worker);
        return response()->json(['success' => true], 204);
    }
}
