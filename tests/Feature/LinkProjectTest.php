<?php

use App\Models\LinkProject;
use App\Models\Project;
use App\Models\User;

use function Pest\Laravel\assertDatabaseHas;

beforeEach(function () {
    $this->actingAs(User::factory()->manager()->create());
});

test('manager can add a link to a project', function () {
    $project = Project::factory()->create();

    $response = test()->postJson("/api/projects/{$project->id}/links", [
        'link' => 'https://example.com',
    ]);

    $response->assertStatus(201);
    assertDatabaseHas('link_projects', [
        'project_id' => $project->id,
        'link' => 'https://example.com',
    ]);
});

test('project link must be a valid http url', function () {
    $project = Project::factory()->create();

    test()->postJson("/api/projects/{$project->id}/links", [
        'link' => 'javascript:alert(1)',
    ])->assertStatus(422)->assertJsonValidationErrors('link');
});

test('manager can list project links', function () {
    $project = Project::factory()->create();
    LinkProject::factory()->create(['project_id' => $project->id]);

    $response = test()->get("/api/projects/{$project->id}/links");

    $response->assertStatus(200);
});

test('manager can remove a link', function () {
    $project = Project::factory()->create();
    $link = LinkProject::factory()->create(['project_id' => $project->id]);

    $response = test()->delete("/api/projects/{$project->id}/links/{$link->id}");

    $response->assertStatus(204);
});
