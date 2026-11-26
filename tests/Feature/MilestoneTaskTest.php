<?php

use App\Models\Milestone;
use App\Models\MilestoneTask;
use App\Models\MilestoneUser;
use App\Models\Project;
use App\Models\ProjectUser;
use App\Models\Role;
use App\Models\User;

use function Pest\Laravel\assertDatabaseHas;

function buildTaskMilestoneUser(Project $project, Milestone $milestone, User $user, Role $role): MilestoneUser
{
    $project->workers()->attach($user, ['role_id' => $role->id]);
    $projectUser = ProjectUser::where('project_id', $project->id)->where('user_id', $user->id)->first();

    return MilestoneUser::create([
        'milestone_id' => $milestone->id,
        'project_user_id' => $projectUser->id,
        'role_id' => $role->id,
    ]);
}

test('manager can create a task', function () {
    $this->actingAs(User::factory()->manager()->create());
    $project = Project::factory()->create();
    $milestone = Milestone::factory()->create(['project_id' => $project->id]);
    $worker = User::factory()->create();
    $role = Role::factory()->create();
    $milestoneUser = buildTaskMilestoneUser($project, $milestone, $worker, $role);

    $response = test()->postJson("/api/projects/{$project->id}/milestones/{$milestone->id}/tasks", [
        'milestone_user_id' => $milestoneUser->id,
        'name' => 'Build API',
        'status' => 'TODO',
    ]);

    $response->assertStatus(201);
    assertDatabaseHas('milestone_tasks', [
        'milestone_user_id' => $milestoneUser->id,
        'name' => 'Build API',
    ]);
});

test('manager can mark a task finished', function () {
    $this->actingAs(User::factory()->manager()->create());
    $project = Project::factory()->create();
    $milestone = Milestone::factory()->create(['project_id' => $project->id]);
    $worker = User::factory()->create();
    $role = Role::factory()->create();
    $milestoneUser = buildTaskMilestoneUser($project, $milestone, $worker, $role);
    $task = MilestoneTask::factory()->create(['milestone_user_id' => $milestoneUser->id]);

    $response = test()->patchJson("/api/projects/{$project->id}/milestones/{$milestone->id}/tasks/{$task->id}", [
        'status' => 'FINISHED',
    ]);

    $response->assertStatus(200);
    assertDatabaseHas('milestone_tasks', [
        'id' => $task->id,
        'status' => 'FINISHED',
    ]);
});

test('user can create a task for their own assignment', function () {
    $user = User::factory()->create();
    $this->actingAs($user);
    $project = Project::factory()->create();
    $milestone = Milestone::factory()->create(['project_id' => $project->id]);
    $role = Role::factory()->create();
    $milestoneUser = buildTaskMilestoneUser($project, $milestone, $user, $role);

    $response = test()->postJson("/api/projects/{$project->id}/milestones/{$milestone->id}/tasks", [
        'milestone_user_id' => $milestoneUser->id,
        'name' => 'My task',
        'status' => 'IN_PROGRESS',
    ]);

    $response->assertStatus(201);
});

test('user cannot mark their task finished', function () {
    $user = User::factory()->create();
    $this->actingAs($user);
    $project = Project::factory()->create();
    $milestone = Milestone::factory()->create(['project_id' => $project->id]);
    $role = Role::factory()->create();
    $milestoneUser = buildTaskMilestoneUser($project, $milestone, $user, $role);
    $task = MilestoneTask::factory()->create(['milestone_user_id' => $milestoneUser->id]);

    $response = test()->patchJson("/api/projects/{$project->id}/milestones/{$milestone->id}/tasks/{$task->id}", [
        'status' => 'FINISHED',
    ]);

    $response->assertStatus(422);
});
