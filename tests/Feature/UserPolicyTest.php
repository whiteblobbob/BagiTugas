<?php

use App\Models\User;
use Illuminate\Support\Facades\Gate;

test('tech support can manage all accounts', function () {
    $tech = User::factory()->techSupport()->create();
    $manager = User::factory()->manager()->create();

    expect(Gate::forUser($tech)->allows('create', User::class))->toBeTrue()
        ->and(Gate::forUser($tech)->allows('viewAny', User::class))->toBeTrue()
        ->and(Gate::forUser($tech)->allows('update', $manager))->toBeTrue()
        ->and(Gate::forUser($tech)->allows('delete', $manager))->toBeTrue();
});

test('manager can manage project lead and user accounts only', function () {
    $manager = User::factory()->manager()->create();
    $projectLead = User::factory()->projectLead()->create();
    $user = User::factory()->create();
    $otherManager = User::factory()->manager()->create();
    $tech = User::factory()->techSupport()->create();

    expect(Gate::forUser($manager)->allows('create', User::class))->toBeTrue()
        ->and(Gate::forUser($manager)->allows('update', $projectLead))->toBeTrue()
        ->and(Gate::forUser($manager)->allows('update', $user))->toBeTrue()
        ->and(Gate::forUser($manager)->allows('update', $otherManager))->toBeFalse()
        ->and(Gate::forUser($manager)->allows('delete', $tech))->toBeFalse();
});

test('regular user can only view and update their own profile', function () {
    $user = User::factory()->create();
    $other = User::factory()->create();

    expect(Gate::forUser($user)->allows('viewAny', User::class))->toBeFalse()
        ->and(Gate::forUser($user)->allows('view', $other))->toBeFalse()
        ->and(Gate::forUser($user)->allows('update', $other))->toBeFalse()
        ->and(Gate::forUser($user)->allows('view', $user))->toBeTrue()
        ->and(Gate::forUser($user)->allows('update', $user))->toBeTrue()
        ->and(Gate::forUser($user)->allows('delete', $user))->toBeFalse();
});
