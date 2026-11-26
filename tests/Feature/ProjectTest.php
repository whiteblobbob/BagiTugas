<?php

use App\Models\Project;
use App\Models\User;

use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\assertDatabaseMissing;

beforeEach(function () {
    $this->actingAs(User::factory()->manager()->create());
});

test('create project', function () {
    $response = test()->postJson('/api/projects', [
        'name' => 'test',
        'description' => 'A test project',
        'client_name' => 'test',
        'budget' => 10000,
        'deadline' => now(),
        'status' => 'PLANNING',
    ]);

    $response->assertStatus(201);
    assertDatabaseHas('projects', [
        'name' => 'test',
        'client_name' => 'test',
        'budget' => 10000,
        'status' => 'PLANNING',
    ]);
});

test('read projects', function () {
    Project::factory()->create();

    $response = test()->get('/api/projects');
    $response->assertStatus(200);
});

test('read project by id', function () {
    $project = Project::factory()->create();

    $response = test()->get("/api/projects/{$project->id}");
    $response->assertStatus(200);
});

test('update project', function () {
    $project = Project::factory()->create();
    $response = test()->patchJson("/api/projects/{$project->id}", ['client_name' => 'test2']);

    $response->assertStatus(200);
    assertDatabaseHas('projects', [
        'id' => $project->id,
        'client_name' => 'test2',
    ]);
});

test('delete project', function () {
    $project = Project::factory()->create();
    $response = test()->delete("/api/projects/{$project->id}");

    $response->assertStatus(204);
    assertDatabaseMissing('projects', ['id' => $project->id]);
});
