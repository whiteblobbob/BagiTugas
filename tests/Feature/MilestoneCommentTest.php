<?php

use App\Models\Milestone;
use App\Models\MilestoneComment;
use App\Models\Project;
use App\Models\User;

use function Pest\Laravel\assertDatabaseHas;

beforeEach(function () {
    $this->actingAs(User::factory()->manager()->create());
});

test('manager can post milestone comment', function () {
    $project = Project::factory()->create();
    $milestone = Milestone::factory()->create(['project_id' => $project->id]);

    $response = test()->postJson("/api/projects/{$project->id}/milestones/{$milestone->id}/comments", [
        'text' => 'Nice progress',
    ]);

    $response->assertStatus(201);
    assertDatabaseHas('milestone_comments', [
        'milestone_id' => $milestone->id,
        'text' => 'Nice progress',
    ]);
});

test('manager can list milestone comments', function () {
    $project = Project::factory()->create();
    $milestone = Milestone::factory()->create(['project_id' => $project->id]);
    MilestoneComment::factory()->create([
        'milestone_id' => $milestone->id,
        'user_id' => User::factory()->create()->id,
    ]);

    $response = test()->get("/api/projects/{$project->id}/milestones/{$milestone->id}/comments");

    $response->assertStatus(200);
});

test('manager can delete milestone comment', function () {
    $project = Project::factory()->create();
    $milestone = Milestone::factory()->create(['project_id' => $project->id]);
    $comment = MilestoneComment::factory()->create([
        'milestone_id' => $milestone->id,
        'user_id' => User::factory()->create()->id,
    ]);

    $response = test()->delete("/api/projects/{$project->id}/milestones/{$milestone->id}/comments/{$comment->id}");

    $response->assertStatus(204);
});
