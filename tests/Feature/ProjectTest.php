<?php

use App\Models\Project;
use App\Models\User;

use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\assertDatabaseMissing;

beforeEach(function () {
    $this->actingAs(User::factory()->create(['role' => 'manager']));
});

test('create project', function () {
    $response = test()->postJson('/api/projects', [
        'name' => 'test',
        'client_name' => 'test',
        'budget' => 10000,
        'deadline' => now(),
    ]);

    $response->assertStatus(201);
    assertDatabaseHas('projects', [
        'name' => 'test',
        'client_name' => 'test',
        'budget' => 10000,
        'status' => 'planning',
    ]);
});

test('read projects', function () {
    Project::factory()->create();

    $response = test()->get('/api/projects');
    $response->assertStatus(200);
});

test('read project by id', function () {
    Project::factory()->create();

    $response = test()->get('/api/projects/1');
    $response->assertStatus(200);
});

test('update project', function () {
    Project::factory()->create();
    $response = test()->patchJson('/api/projects/1', ['client_name' => 'test2']);

    $response->assertStatus(200);
    assertDatabaseHas('projects', [
        'id' => 1,
        'client_name' => 'test2',
    ]);
});

test('delete project', function () {
    Project::factory()->create();
    $response = test()->delete('/api/projects/1');

    $response->assertStatus(204);
    assertDatabaseMissing('projects', ['id' => 1]);
});
