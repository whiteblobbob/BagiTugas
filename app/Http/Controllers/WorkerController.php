<?php

namespace App\Http\Controllers;

use App\Http\Requests\WorkerStoreRequest;
use App\Http\Requests\WorkerUpdateRequest;
use App\Services\WorkerService;

class WorkerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(WorkerService $workerService)
    {
        $workers = $workerService->getWorkers(15)->items();
        return response()->json(["success" => true, "data" => $workers]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(WorkerStoreRequest $request, WorkerService $workerService)
    {
        $worker = $workerService->createWorker($request->validated());
        return response()->json(["success" => true, "data" => $worker], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id, WorkerService $workerService)
    {
        $worker = $workerService->getWorker($id);
        return response()->json(["success" => true, "data" => $worker]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(WorkerUpdateRequest $request, string $id, WorkerService $workerService)
    {
        $workerService->updateWorker($id, $request->validated());
        return response()->json(["success" => true]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id, WorkerService $workerService)
    {
        $workerService->deleteWorker($id);
        return response()->json(["success" => true], 204);
    }
}
