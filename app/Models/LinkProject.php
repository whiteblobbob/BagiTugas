<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LinkProject extends Model
{
    use HasFactory, HasUlids;

    protected $table = 'link_projects';

    public $timestamps = false;

    protected $fillable = [
        'project_id',
        'link',
    ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }
}
