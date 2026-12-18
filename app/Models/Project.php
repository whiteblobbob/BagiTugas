<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Project extends Model
{
    use HasFactory, HasUlids;

    protected $fillable = [
        'project_lead_id',
        'name',
        'description',
        'client_name',
        'budget',
        'status',
        'deadline',
    ];

    protected $attributes = [
        'status' => 'PLANNING',
    ];

    protected function casts(): array
    {
        return [
            'deadline' => 'datetime',
            'budget' => 'integer',
        ];
    }

    public function lead(): BelongsTo
    {
        return $this->belongsTo(User::class, 'project_lead_id');
    }

    public function workers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'project_user')
            ->using(ProjectUser::class)
            ->withPivot('role_id');
    }

    public function links(): HasMany
    {
        return $this->hasMany(LinkProject::class);
    }

    public function milestones(): HasMany
    {
        return $this->hasMany(Milestone::class);
    }
}
