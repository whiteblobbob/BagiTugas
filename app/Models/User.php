<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'system_role', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, HasUlids, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class, 'role_user');
    }

    public function projects(): BelongsToMany
    {
        return $this->belongsToMany(Project::class, 'project_user')
            ->withPivot(['jobdesk', 'is_project_lead']);
    }

    public function isTechSupport(): bool
    {
        return $this->system_role === 'TECH_SUPPORT';
    }

    public function isManager(): bool
    {
        return $this->system_role === 'MANAGER';
    }

    public function isProjectLead(): bool
    {
        return $this->system_role === 'PROJECT_LEAD';
    }

    public function isUser(): bool
    {
        return $this->system_role === 'USER';
    }

    public function isProjectLeadFor(Project $project): bool
    {
        return $this->isManager()
            || ($this->isProjectLead()
                && $this->projects()
                    ->whereKey($project->getKey())
                    ->wherePivot('is_project_lead', true)
                    ->exists());
    }
}
