<?php

namespace App\Services;

use App\Models\Project;
use App\Models\ProjectWorker;

class ProjectWorkerService
{
    public function getWorkers(int $projectId)
    {
        $workers = Project::find($projectId)->workers();
        return $workers;
    }

    public function assignWorker(int $projectId, int $workerId)
    {
        $relation = new ProjectWorker(['project_id' => $projectId, 'worker_id' => $workerId]);
    }

    public function removeWorker(int $projectId, int $workerId)
    {
        $relation = ProjectWorker::where('project_id', '=', $projectId)
            ->andWhere('worker_id', '=', $workerId);

        $relation->delete();
    }
}
