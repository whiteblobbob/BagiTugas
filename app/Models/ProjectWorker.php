<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProjectWorker extends Model
{
    protected $fillable = [
        "project_id",
        "worker_id"
    ];
}
