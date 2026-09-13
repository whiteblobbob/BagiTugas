<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'client_name',
        'status',
        'deadline'
    ];

    protected function casts()
    {
        return [
            'deadline' => "datetime"
        ];
    }

    public function workers()
    {
        return $this->belongsToMany(User::class, 'project_worker');
    }
}
