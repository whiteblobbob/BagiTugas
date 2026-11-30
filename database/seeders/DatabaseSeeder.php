<?php

namespace Database\Seeders;

use App\Models\LinkProject;
use App\Models\Project;
use App\Models\ProjectUser;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->techSupport()->create([
            'name' => 'Tech Support',
            'email' => 'tech@example.com',
        ]);

        User::factory()->manager()->create();
        $projectLead = User::factory()->projectLead()->create();
        $member = User::factory()->create();

        $role = Role::factory()->create([
            'name' => 'Frontend Developer',
        ]);

        $project = Project::factory()->create([
            'project_lead_id' => $projectLead->id,
        ]);

        ProjectUser::factory()->create([
            'project_id' => $project->id,
            'user_id' => $member->id,
            'role_id' => $role->id,
        ]);

        LinkProject::factory()->create([
            'project_id' => $project->id,
        ]);
    }
}
