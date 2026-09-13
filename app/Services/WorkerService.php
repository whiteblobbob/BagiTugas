<?php

namespace App\Services;

use App\Models\Worker;
use Illuminate\Pagination\LengthAwarePaginator;

class WorkerService
{
    public function createWorker(array $attributes): Worker
    {
        $worker = new Worker($attributes);
        $worker->save();

        return $worker;
    }

    public function getWorkers(int $perPage): LengthAwarePaginator
    {
        $worker = Worker::latest()->paginate($perPage);
        return $worker;
    }

    public function getWorker(int $id): Worker
    {
        $worker = Worker::find($id);
        return $worker;
    }

    public function updateWorker(int $id, array $attributes)
    {
        $worker = Worker::find($id);

        if ($worker) {
            $worker->update($attributes);
        }
    }

    public function deleteWorker(int $id)
    {
        $worker = Worker::find($id);

        if ($worker) {
            $worker->delete();
        }
    }
}
