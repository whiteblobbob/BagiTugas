<?php

use App\Models\Milestone;
use App\Models\Project;
use App\Models\User;
use Illuminate\Support\Facades\Gate;

test('manager can manage milestones', function () {
    $manager = User::factory()->manager()->create();
    $project = Project::factory()->create();
    $milestone = Milestone::factory()->create(['project_id' => $project->id]);

    expect(Gate::forUser($manager)->allows('create', [Milestone::class, $project]))->toBeTrue()
        ->and(Gate::forUser($manager)->allows('update', $milestone))->toBeTrue()
        ->and(Gate::forUser($manager)->allows('delete', $milestone))->toBeTrue();
});

test('project lead can manage milestones of their project', function () {
    $lead = User::factory()->projectLead()->create();
    $project = Project::factory()->create(['project_lead_id' => $lead->id]);
    $milestone = Milestone::factory()->create(['project_id' => $project->id]);

    expect(Gate::forUser($lead)->allows('create', [Milestone::class, $project]))->toBeTrue()
        ->and(Gate::forUser($lead)->allows('update', $milestone))->toBeTrue()
        ->and(Gate::forUser($lead)->allows('delete', $milestone))->toBeTrue();
});

test('project lead cannot manage milestones of other projects', function () {
    $lead = User::factory()->projectLead()->create();
    $project = Project::factory()->create();
    $milestone = Milestone::factory()->create(['project_id' => $project->id]);

    expect(Gate::forUser($lead)->allows('create', [Milestone::class, $project]))->toBeFalse()
        ->and(Gate::forUser($lead)->allows('update', $milestone))->toBeFalse();
});

test('user has read-only access to milestones', function () {
    $user = User::factory()->create();
    $project = Project::factory()->create();
    $project->workers()->attach($user);
    $milestone = Milestone::factory()->create(['project_id' => $project->id]);

    expect(Gate::forUser($user)->allows('view', $milestone))->toBeTrue()
        ->and(Gate::forUser($user)->allows('create', [Milestone::class, $project]))->toBeFalse()
        ->and(Gate::forUser($user)->allows('update', $milestone))->toBeFalse();
});
