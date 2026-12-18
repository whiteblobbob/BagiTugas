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

function projectPayload(array $overrides = []): array
{
    return [
        'name' => 'test',
        'description' => 'A test project',
        'client_name' => 'test',
        'budget' => 10000,
        'deadline' => today()->addWeek()->toDateString(),
        ...$overrides,
    ];
}

test('project lead must have the project lead role', function () {
    $member = User::factory()->create();

    test()->postJson('/api/projects', projectPayload(['project_lead_id' => $member->id]))
        ->assertStatus(422)
        ->assertJsonValidationErrors('project_lead_id');

    $lead = User::factory()->projectLead()->create();

    test()->postJson('/api/projects', projectPayload(['project_lead_id' => $lead->id]))
        ->assertStatus(201);

    assertDatabaseHas('projects', ['project_lead_id' => $lead->id]);
});

test('project status defaults to planning and cannot be changed on create', function () {
    $response = test()->postJson('/api/projects', projectPayload());

    $response->assertStatus(201)
        ->assertJsonPath('data.status', 'PLANNING');

    assertDatabaseHas('projects', ['name' => 'test', 'status' => 'PLANNING']);

    test()->postJson('/api/projects', projectPayload(['status' => 'IN_PROGRESS']))
        ->assertStatus(422)
        ->assertJsonValidationErrors('status');
});

test('project deadline cannot be in the past', function () {
    test()->postJson('/api/projects', projectPayload(['deadline' => today()->subDay()->toDateString()]))
        ->assertStatus(422)
        ->assertJsonValidationErrors('deadline');

    $project = Project::factory()->create();

    test()->patchJson("/api/projects/{$project->id}", ['deadline' => today()->subDay()->toDateString()])
        ->assertStatus(422)
        ->assertJsonValidationErrors('deadline');
});
