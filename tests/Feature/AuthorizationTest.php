<?php

use App\Models\Project;
use App\Models\User;
use Illuminate\Support\Facades\Gate;

test('manager has full project access', function () {
    $manager = User::factory()->manager()->create();
    $project = Project::factory()->create();

    expect(Gate::forUser($manager)->allows('create', Project::class))->toBeTrue()
        ->and(Gate::forUser($manager)->allows('view', $project))->toBeTrue()
        ->and(Gate::forUser($manager)->allows('update', $project))->toBeTrue()
        ->and(Gate::forUser($manager)->allows('delete', $project))->toBeTrue();
});

test('project lead has full access only to assigned lead project', function () {
    $lead = User::factory()->projectLead()->create();
    $project = Project::factory()->create();
    $otherProject = Project::factory()->create();

    $project->workers()->attach($lead, ['is_project_lead' => true]);

    expect(Gate::forUser($lead)->allows('view', $project))->toBeTrue()
        ->and(Gate::forUser($lead)->allows('update', $project))->toBeTrue()
        ->and(Gate::forUser($lead)->allows('delete', $project))->toBeTrue()
        ->and(Gate::forUser($lead)->allows('view', $otherProject))->toBeFalse();
});

test('user role can only view assigned projects', function () {
    $user = User::factory()->create();
    $project = Project::factory()->create();
    $otherProject = Project::factory()->create();

    $project->workers()->attach($user);

    expect(Gate::forUser($user)->allows('view', $project))->toBeTrue()
        ->and(Gate::forUser($user)->allows('update', $project))->toBeFalse()
        ->and(Gate::forUser($user)->allows('view', $otherProject))->toBeFalse();
});
