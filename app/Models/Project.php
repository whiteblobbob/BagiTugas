<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'client_name',
        'budget',
        'status',
        'deadline',
    ];

    protected function casts()
    {
        return [
            'deadline' => 'datetime',
            'budget' => 'integer',
        ];
    }

    public function workers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'project_user')
            ->withPivot(['jobdesk', 'is_project_lead']);
    }
}
