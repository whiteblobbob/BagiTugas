<?php

use App\Models\Milestone;
use App\Models\MilestoneTask;
use App\Models\MilestoneUser;
use App\Models\Project;
use App\Models\ProjectUser;
use App\Models\Role;
use App\Models\User;

use function Pest\Laravel\assertDatabaseHas;

test('manager can post a task comment', function () {
    $this->actingAs(User::factory()->manager()->create());
    $project = Project::factory()->create();
    $milestone = Milestone::factory()->create(['project_id' => $project->id]);
    $worker = User::factory()->create();
    $role = Role::factory()->create();
    $project->workers()->attach($worker, ['role_id' => $role->id]);
    $projectUser = ProjectUser::where('project_id', $project->id)->where('user_id', $worker->id)->first();
    $milestoneUser = MilestoneUser::create([
        'milestone_id' => $milestone->id,
        'project_user_id' => $projectUser->id,
        'role_id' => $role->id,
    ]);
    $task = MilestoneTask::factory()->create(['milestone_user_id' => $milestoneUser->id]);

    $response = test()->postJson("/api/projects/{$project->id}/milestones/{$milestone->id}/tasks/{$task->id}/comments", [
        'text' => 'Looking good',
    ]);

    $response->assertStatus(201);
    assertDatabaseHas('milestone_task_comments', [
        'milestone_task_id' => $task->id,
        'text' => 'Looking good',
    ]);
});

test('user can comment on their own task', function () {
    $user = User::factory()->create();
    $this->actingAs($user);
    $project = Project::factory()->create();
    $milestone = Milestone::factory()->create(['project_id' => $project->id]);
    $role = Role::factory()->create();
    $project->workers()->attach($user, ['role_id' => $role->id]);
    $projectUser = ProjectUser::where('project_id', $project->id)->where('user_id', $user->id)->first();
    $milestoneUser = MilestoneUser::create([
        'milestone_id' => $milestone->id,
        'project_user_id' => $projectUser->id,
        'role_id' => $role->id,
    ]);
    $task = MilestoneTask::factory()->create(['milestone_user_id' => $milestoneUser->id]);

    $response = test()->postJson("/api/projects/{$project->id}/milestones/{$milestone->id}/tasks/{$task->id}/comments", [
        'text' => 'My update',
    ]);

    $response->assertStatus(201);
});
