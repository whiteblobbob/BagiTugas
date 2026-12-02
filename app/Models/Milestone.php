<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Milestone extends Model
{
    use HasFactory, HasUlids;

    protected $fillable = [
        'project_id',
        'name',
        'is_finished',
    ];

    public $timestamps = false;

    protected function casts(): array
    {
        return [
            'is_finished' => 'boolean',
        ];
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(MilestoneComment::class);
    }

    public function assignedMembers(): HasMany
    {
        return $this->hasMany(MilestoneUser::class);
    }

    public function tasks(): HasManyThrough
    {
        return $this->hasManyThrough(MilestoneTask::class, MilestoneUser::class, 'milestone_id', 'milestone_user_id');
    }
}
