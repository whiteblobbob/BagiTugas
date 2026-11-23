<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProjectUser extends Model
{
    protected $fillable = [
        'project_id',
        'user_id',
        'is_project_lead',
        'jobdesk',
    ];

    protected function casts(): array
    {
        return [
            'is_project_lead' => 'boolean',
        ];
    }
}
