<?php

use App\Models\Project;
use App\Models\User;
use Illuminate\Support\Facades\Gate;

test('manager has full project access', function () {
    $manager = User::factory()->create(['role' => 'manager']);
    $project = Project::factory()->create();

    expect(Gate::forUser($manager)->allows('create', Project::class))->toBeTrue()
        ->and(Gate::forUser($manager)->allows('view', $project))->toBeTrue()
        ->and(Gate::forUser($manager)->allows('update', $project))->toBeTrue()
        ->and(Gate::forUser($manager)->allows('delete', $project))->toBeTrue();
});

test('project lead has full access only to assigned lead project', function () {
    $lead = User::factory()->create(['role' => 'project_lead']);
    $project = Project::factory()->create();
    $otherProject = Project::factory()->create();

    $project->workers()->attach($lead, ['is_project_lead' => true]);

    expect(Gate::forUser($lead)->allows('view', $project))->toBeTrue()
        ->and(Gate::forUser($lead)->allows('update', $project))->toBeTrue()
        ->and(Gate::forUser($lead)->allows('delete', $project))->toBeTrue()
        ->and(Gate::forUser($lead)->allows('view', $otherProject))->toBeFalse();
});

test('team role can only view assigned projects', function () {
    $frontend = User::factory()->create(['role' => 'frontend']);
    $project = Project::factory()->create();
    $otherProject = Project::factory()->create();

    $project->workers()->attach($frontend);

    expect(Gate::forUser($frontend)->allows('view', $project))->toBeTrue()
        ->and(Gate::forUser($frontend)->allows('update', $project))->toBeFalse()
        ->and(Gate::forUser($frontend)->allows('view', $otherProject))->toBeFalse();
});
