<?php

use App\Models\Worker;

use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\assertDatabaseMissing;

test('create worker', function () {
    $response = test()->postJson('/api/workers', [
        'name' => "test"
    ]);

    $response->assertStatus(201);
    assertDatabaseHas('workers', [
        'name' => "test",
    ]);
});

test('read workers', function () {
    Worker::factory()->create();
    $response = test()->get('/api/workers');

    $response->assertStatus(200);
});

test('read worker by id', function () {
    Worker::factory()->create();
    $response = test()->get('/api/workers/1');

    $response->assertStatus(200);
});

test('update worker', function () {
    Worker::factory()->create();
    $response = test()->patchJson('/api/workers/1', ['name' => "test2"]);

    $response->assertStatus(200);
    assertDatabaseHas('workers', [
        'id' => 1,
        'name' => "test2",
    ]);
});

test('delete worker', function () {
    Worker::factory()->create();
    $response = test()->delete('/api/workers/1');

    $response->assertStatus(204);
    assertDatabaseMissing('workers', [
        'id' => 1
    ]);
});
