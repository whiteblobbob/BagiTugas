<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MilestoneTask extends Model
{
    use HasFactory, HasUlids;

    protected $fillable = [
        'milestone_user_id',
        'name',
        'status',
    ];

    public function milestoneUser(): BelongsTo
    {
        return $this->belongsTo(MilestoneUser::class);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(MilestoneTaskComment::class);
    }
}
