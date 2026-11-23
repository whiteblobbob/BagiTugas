<?php

use App\Models\Project;
use App\Models\User;

use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\assertDatabaseMissing;

beforeEach(function () {
    $this->actingAs(User::factory()->create(['role' => 'manager']));
});

test('create user', function () {
    $response = test()->postJson('/api/users', [
        'name' => 'test',
        'role' => 'manager',
        'email' => 'test@example.com',
        'password' => 'password123',
    ]);

    $response->assertStatus(201);
    assertDatabaseHas('users', [
        'name' => 'test',
        'role' => 'manager',
    ]);
});

test('read users', function () {
    User::factory()->create();
    $response = test()->get('/api/users');

    $response->assertStatus(200);
});

test('read user by id', function () {
    User::factory()->create();
    $response = test()->get('/api/users/1');

    $response->assertStatus(200);
});

test('update user', function () {
    User::factory()->create();
    $response = test()->patchJson('/api/users/1', ['name' => 'test2']);

    $response->assertStatus(200);
    assertDatabaseHas('users', [
        'id' => 1,
        'name' => 'test2',
    ]);
});

test('delete user', function () {
    User::factory()->create();
    $response = test()->delete('/api/users/1');

    $response->assertStatus(204);
    assertDatabaseMissing('users', [
        'id' => 1,
    ]);
});

test('create user with null role', function () {
    $response = test()->postJson('/api/users', [
        'name' => 'null role user',
        'role' => null,
        'email' => 'nullrole@example.com',
        'password' => 'password123',
    ]);

    $response->assertStatus(201);
    assertDatabaseHas('users', [
        'name' => 'null role user',
        'role' => null,
    ]);
});

test('update user role to null', function () {
    $user = User::factory()->create(['role' => 'frontend']);
    $response = test()->patchJson("/api/users/{$user->id}", [
        'role' => null,
    ]);

    $response->assertStatus(200);
    assertDatabaseHas('users', [
        'id' => $user->id,
        'role' => null,
    ]);
});

test('user with null role is not manager or project lead', function () {
    $user = User::factory()->withoutRole()->create();
    $project = Project::factory()->create();

    expect($user->role)->toBeNull()
        ->and($user->isManager())->toBeFalse()
        ->and($user->isProjectLeadFor($project))->toBeFalse();
});
