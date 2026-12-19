<?php

use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Gate;

test('tech support and manager can manage roles', function () {
    $role = Role::factory()->create();

    foreach ([User::factory()->techSupport()->create(), User::factory()->manager()->create()] as $user) {
        expect(Gate::forUser($user)->allows('viewAny', Role::class))->toBeTrue()
            ->and(Gate::forUser($user)->allows('view', $role))->toBeTrue()
            ->and(Gate::forUser($user)->allows('create', Role::class))->toBeTrue()
            ->and(Gate::forUser($user)->allows('update', $role))->toBeTrue()
            ->and(Gate::forUser($user)->allows('delete', $role))->toBeTrue();
    }
});

test('project lead and user cannot manage roles', function () {
    $role = Role::factory()->create();

    foreach ([User::factory()->projectLead()->create(), User::factory()->create()] as $user) {
        expect(Gate::forUser($user)->allows('viewAny', Role::class))->toBeFalse()
            ->and(Gate::forUser($user)->allows('view', $role))->toBeFalse()
            ->and(Gate::forUser($user)->allows('create', Role::class))->toBeFalse()
            ->and(Gate::forUser($user)->allows('update', $role))->toBeFalse()
            ->and(Gate::forUser($user)->allows('delete', $role))->toBeFalse();
    }
});

test('only managers and tech support can access the roles resource', function () {
    $this->actingAs(User::factory()->manager()->create())
        ->get('/roles')
        ->assertOk();

    $this->actingAs(User::factory()->techSupport()->create())
        ->get('/roles')
        ->assertOk();

    $this->actingAs(User::factory()->projectLead()->create())
        ->get('/roles')
        ->assertForbidden();

    $this->actingAs(User::factory()->create())
        ->get('/roles')
        ->assertForbidden();
});
