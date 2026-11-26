<?php

use App\Models\Milestone;
use App\Models\Project;
use App\Models\User;

use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\assertDatabaseMissing;

beforeEach(function () {
    $this->actingAs(User::factory()->manager()->create());
});

test('create milestone', function () {
    $project = Project::factory()->create();

    $response = test()->postJson("/api/projects/{$project->id}/milestones", [
        'name' => 'First milestone',
    ]);

    $response->assertStatus(201);
    assertDatabaseHas('milestones', [
        'project_id' => $project->id,
        'name' => 'First milestone',
    ]);
});

test('read milestones', function () {
    $project = Project::factory()->create();
    Milestone::factory()->create(['project_id' => $project->id]);

    $response = test()->get("/api/projects/{$project->id}/milestones");

    $response->assertStatus(200);
});

test('update milestone', function () {
    $project = Project::factory()->create();
    $milestone = Milestone::factory()->create(['project_id' => $project->id]);

    $response = test()->patchJson("/api/projects/{$project->id}/milestones/{$milestone->id}", [
        'is_finished' => true,
    ]);

    $response->assertStatus(200);
    assertDatabaseHas('milestones', [
        'id' => $milestone->id,
        'is_finished' => 1,
    ]);
});

test('delete milestone', function () {
    $project = Project::factory()->create();
    $milestone = Milestone::factory()->create(['project_id' => $project->id]);

    $response = test()->delete("/api/projects/{$project->id}/milestones/{$milestone->id}");

    $response->assertStatus(204);
    assertDatabaseMissing('milestones', ['id' => $milestone->id]);
});
