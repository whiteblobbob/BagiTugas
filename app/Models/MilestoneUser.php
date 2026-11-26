<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MilestoneUser extends Model
{
    use HasFactory, HasUlids;

    protected $table = 'milestone_user';

    protected $fillable = [
        'milestone_id',
        'project_user_id',
        'role_id',
    ];

    public $timestamps = false;

    public function milestone(): BelongsTo
    {
        return $this->belongsTo(Milestone::class);
    }

    public function projectUser(): BelongsTo
    {
        return $this->belongsTo(ProjectUser::class);
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(MilestoneTask::class);
    }
}
