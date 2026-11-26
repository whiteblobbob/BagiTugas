<?php

use App\Models\User;

use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\assertDatabaseMissing;

beforeEach(function () {
    $this->actingAs(User::factory()->techSupport()->create());
});

test('create user', function () {
    $response = test()->postJson('/api/users', [
        'name' => 'test',
        'system_role' => 'MANAGER',
        'email' => 'test@example.com',
        'password' => 'password123',
    ]);

    $response->assertStatus(201);
    assertDatabaseHas('users', [
        'name' => 'test',
        'system_role' => 'MANAGER',
    ]);
});

test('read users', function () {
    User::factory()->create();
    $response = test()->get('/api/users');

    $response->assertStatus(200);
});

test('read user by id', function () {
    $user = User::factory()->create();
    $response = test()->get("/api/users/{$user->id}");

    $response->assertStatus(200);
});

test('update user', function () {
    $user = User::factory()->create();
    $response = test()->patchJson("/api/users/{$user->id}", ['name' => 'test2']);

    $response->assertStatus(200);
    assertDatabaseHas('users', [
        'id' => $user->id,
        'name' => 'test2',
    ]);
});

test('delete user', function () {
    $user = User::factory()->create();
    $response = test()->delete("/api/users/{$user->id}");

    $response->assertStatus(204);
    assertDatabaseMissing('users', [
        'id' => $user->id,
    ]);
});

test('create user with null role', function () {
    $response = test()->postJson('/api/users', [
        'name' => 'null role user',
        'system_role' => null,
        'email' => 'nullrole@example.com',
        'password' => 'password123',
    ]);

    $response->assertStatus(201);
    assertDatabaseHas('users', [
        'name' => 'null role user',
        'system_role' => null,
    ]);
});

test('update user role to null', function () {
    $user = User::factory()->projectLead()->create();
    $response = test()->patchJson("/api/users/{$user->id}", [
        'system_role' => null,
    ]);

    $response->assertStatus(200);
    assertDatabaseHas('users', [
        'id' => $user->id,
        'system_role' => null,
    ]);
});

test('user with null role is not manager or project lead', function () {
    $user = User::factory()->withoutRole()->create();

    expect($user->system_role)->toBeNull()
        ->and($user->isManager())->toBeFalse()
        ->and($user->isProjectLead())->toBeFalse();
});
