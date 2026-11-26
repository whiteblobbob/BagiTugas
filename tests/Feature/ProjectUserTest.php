<?php

use App\Models\Project;
use App\Models\Role;
use App\Models\User;

use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\assertDatabaseMissing;

beforeEach(function () {
    $this->actingAs(User::factory()->manager()->create());
});

test('assign user', function () {
    $project = Project::factory()->create();
    $user = User::factory()->create();
    $response = test()->postJson("/api/projects/{$project->id}/workers", [
        'user_id' => $user->id,
    ]);

    $response->assertStatus(201);
    assertDatabaseHas('project_user', [
        'project_id' => $project->id,
        'user_id' => $user->id,
    ]);
});

test('assign user with role', function () {
    $project = Project::factory()->create();
    $user = User::factory()->create();
    $role = Role::factory()->create();
    $response = test()->postJson("/api/projects/{$project->id}/workers", [
        'user_id' => $user->id,
        'role_id' => $role->id,
    ]);

    $response->assertStatus(201);
    assertDatabaseHas('project_user', [
        'project_id' => $project->id,
        'user_id' => $user->id,
        'role_id' => $role->id,
    ]);
});

test('show users', function () {
    $project = Project::factory()->create();
    $user = User::factory()->create();
    $project->workers()->syncWithoutDetaching([$user->id]);
    $response = test()->get("/api/projects/{$project->id}/workers");

    $response->assertStatus(200);
});

test('remove user', function () {
    $project = Project::factory()->create();
    $user = User::factory()->create();
    $project->workers()->syncWithoutDetaching([$user->id]);
    $response = test()->delete("/api/projects/{$project->id}/workers/{$user->id}");

    $response->assertStatus(204);
    assertDatabaseMissing('project_user', [
        'project_id' => $project->id,
        'user_id' => $user->id,
    ]);
});
