<?php

use App\Models\Project;
use App\Models\User;
use Illuminate\Support\Facades\Gate;

test('tech support has full project access', function () {
    $tech = User::factory()->techSupport()->create();
    $project = Project::factory()->create();

    expect(Gate::forUser($tech)->allows('create', Project::class))->toBeTrue()
        ->and(Gate::forUser($tech)->allows('view', $project))->toBeTrue()
        ->and(Gate::forUser($tech)->allows('update', $project))->toBeTrue()
        ->and(Gate::forUser($tech)->allows('delete', $project))->toBeTrue();
});

test('manager has full project access', function () {
    $manager = User::factory()->manager()->create();
    $project = Project::factory()->create();

    expect(Gate::forUser($manager)->allows('create', Project::class))->toBeTrue()
        ->and(Gate::forUser($manager)->allows('view', $project))->toBeTrue()
        ->and(Gate::forUser($manager)->allows('update', $project))->toBeTrue()
        ->and(Gate::forUser($manager)->allows('delete', $project))->toBeTrue();
});

test('project lead has full access to their project and read-only access elsewhere', function () {
    $lead = User::factory()->projectLead()->create();
    $own = Project::factory()->create(['project_lead_id' => $lead->id]);
    $other = Project::factory()->create();

    expect(Gate::forUser($lead)->allows('create', Project::class))->toBeFalse()
        ->and(Gate::forUser($lead)->allows('view', $own))->toBeTrue()
        ->and(Gate::forUser($lead)->allows('update', $own))->toBeTrue()
        ->and(Gate::forUser($lead)->allows('delete', $own))->toBeTrue()
        ->and(Gate::forUser($lead)->allows('view', $other))->toBeTrue()
        ->and(Gate::forUser($lead)->allows('update', $other))->toBeFalse();
});

test('user has read-only access to assigned projects', function () {
    $user = User::factory()->create();
    $assigned = Project::factory()->create();
    $other = Project::factory()->create();

    $assigned->workers()->attach($user);

    expect(Gate::forUser($user)->allows('create', Project::class))->toBeFalse()
        ->and(Gate::forUser($user)->allows('view', $assigned))->toBeTrue()
        ->and(Gate::forUser($user)->allows('update', $assigned))->toBeFalse()
        ->and(Gate::forUser($user)->allows('view', $other))->toBeFalse();
});
