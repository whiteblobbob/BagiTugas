<?php

use App\Models\Milestone;
use App\Models\MilestoneTask;
use App\Models\MilestoneUser;
use App\Models\Project;
use App\Models\ProjectUser;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Gate;

test('manager can manage all tasks', function () {
    $manager = User::factory()->manager()->create();
    $role = Role::factory()->create();
    $project = Project::factory()->create();
    $milestone = Milestone::factory()->create(['project_id' => $project->id]);
    $worker = User::factory()->create();
    $project->workers()->attach($worker, ['role_id' => $role->id]);
    $projectUser = ProjectUser::where('project_id', $project->id)->where('user_id', $worker->id)->first();
    $milestoneUser = MilestoneUser::create([
        'milestone_id' => $milestone->id,
        'project_user_id' => $projectUser->id,
        'role_id' => $role->id,
    ]);
    $task = MilestoneTask::factory()->create(['milestone_user_id' => $milestoneUser->id]);

    expect(Gate::forUser($manager)->allows('create', [MilestoneTask::class, $milestone]))->toBeTrue()
        ->and(Gate::forUser($manager)->allows('update', $task))->toBeTrue()
        ->and(Gate::forUser($manager)->allows('delete', $task))->toBeTrue();
});

test('project lead can manage tasks of their project', function () {
    $lead = User::factory()->projectLead()->create();
    $role = Role::factory()->create();
    $project = Project::factory()->create(['project_lead_id' => $lead->id]);
    $milestone = Milestone::factory()->create(['project_id' => $project->id]);
    $worker = User::factory()->create();
    $project->workers()->attach($worker, ['role_id' => $role->id]);
    $projectUser = ProjectUser::where('project_id', $project->id)->where('user_id', $worker->id)->first();
    $milestoneUser = MilestoneUser::create([
        'milestone_id' => $milestone->id,
        'project_user_id' => $projectUser->id,
        'role_id' => $role->id,
    ]);
    $task = MilestoneTask::factory()->create(['milestone_user_id' => $milestoneUser->id]);

    expect(Gate::forUser($lead)->allows('create', [MilestoneTask::class, $milestone]))->toBeTrue()
        ->and(Gate::forUser($lead)->allows('update', $task))->toBeTrue()
        ->and(Gate::forUser($lead)->allows('delete', $task))->toBeTrue();
});

test('user can update their own task but not others', function () {
    $owner = User::factory()->create();
    $other = User::factory()->create();
    $ownerRole = Role::factory()->create();
    $otherRole = Role::factory()->create();
    $project = Project::factory()->create();
    $milestone = Milestone::factory()->create(['project_id' => $project->id]);

    $project->workers()->attach($owner, ['role_id' => $ownerRole->id]);
    $project->workers()->attach($other, ['role_id' => $otherRole->id]);

    $ownerProjectUser = ProjectUser::where('project_id', $project->id)->where('user_id', $owner->id)->first();
    $otherProjectUser = ProjectUser::where('project_id', $project->id)->where('user_id', $other->id)->first();

    $ownerAssignment = MilestoneUser::create([
        'milestone_id' => $milestone->id,
        'project_user_id' => $ownerProjectUser->id,
        'role_id' => $ownerRole->id,
    ]);
    $otherAssignment = MilestoneUser::create([
        'milestone_id' => $milestone->id,
        'project_user_id' => $otherProjectUser->id,
        'role_id' => $otherRole->id,
    ]);

    $ownTask = MilestoneTask::factory()->create(['milestone_user_id' => $ownerAssignment->id]);
    $otherTask = MilestoneTask::factory()->create(['milestone_user_id' => $otherAssignment->id]);

    expect(Gate::forUser($owner)->allows('update', $ownTask))->toBeTrue()
        ->and(Gate::forUser($owner)->allows('update', $otherTask))->toBeFalse()
        ->and(Gate::forUser($owner)->allows('delete', $ownTask))->toBeFalse()
        ->and(Gate::forUser($owner)->allows('requestReview', $ownTask))->toBeTrue()
        ->and(Gate::forUser($owner)->allows('requestReview', $otherTask))->toBeFalse();
});

test('managers cannot request review even for their own task', function () {
    $manager = User::factory()->manager()->create();
    $role = Role::factory()->create();
    $project = Project::factory()->create();
    $milestone = Milestone::factory()->create(['project_id' => $project->id]);

    $project->workers()->attach($manager, ['role_id' => $role->id]);
    $projectUser = ProjectUser::where('project_id', $project->id)->where('user_id', $manager->id)->first();
    $milestoneUser = MilestoneUser::create([
        'milestone_id' => $milestone->id,
        'project_user_id' => $projectUser->id,
        'role_id' => $role->id,
    ]);
    $task = MilestoneTask::factory()->create(['milestone_user_id' => $milestoneUser->id]);

    expect(Gate::forUser($manager)->allows('requestReview', $task))->toBeFalse()
        ->and(Gate::forUser($manager)->allows('review', $task))->toBeTrue();
});
