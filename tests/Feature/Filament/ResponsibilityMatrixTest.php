<?php

use App\Filament\Resources\Projects\Pages\EditProject;
use App\Filament\Resources\Projects\RelationManagers\ResponsibilityMatrixRelationManager;
use App\Models\Milestone;
use App\Models\Project;
use App\Models\ProjectUser;
use App\Models\Role;
use App\Models\User;
use Livewire\Livewire;

use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\assertDatabaseMissing;

beforeEach(function () {
    $this->actingAs(User::factory()->techSupport()->create());
});

test('responsibility matrix assigns, changes and clears a milestone role', function () {
    $role = Role::factory()->create(['name' => 'Frontend Engineer']);
    $project = Project::factory()->create();
    $milestone = Milestone::factory()->create(['project_id' => $project->id]);

    $firstWorker = User::factory()->create();
    $project->workers()->attach($firstWorker, ['role_id' => $role->id]);

    $secondWorker = User::factory()->create();
    $project->workers()->attach($secondWorker, ['role_id' => $role->id]);

    $firstProjectUser = ProjectUser::query()
        ->where('project_id', $project->id)
        ->where('user_id', $firstWorker->id)
        ->firstOrFail();

    $secondProjectUser = ProjectUser::query()
        ->where('project_id', $project->id)
        ->where('user_id', $secondWorker->id)
        ->firstOrFail();

    $column = "role_{$role->id}";

    $component = Livewire::test(ResponsibilityMatrixRelationManager::class, [
        'ownerRecord' => $project,
        'pageClass' => EditProject::class,
    ])
        ->assertCanSeeTableRecords([$milestone]);

    $component->call('updateTableColumnState', $column, $milestone->getKey(), $firstProjectUser->id);

    assertDatabaseHas('milestone_user', [
        'milestone_id' => $milestone->id,
        'role_id' => $role->id,
        'project_user_id' => $firstProjectUser->id,
    ]);

    $component
        ->call('updateTableColumnState', $column, $milestone->getKey(), $secondProjectUser->id)
        ->assertTableColumnStateSet($column, $secondProjectUser->id, $milestone);

    assertDatabaseHas('milestone_user', [
        'milestone_id' => $milestone->id,
        'role_id' => $role->id,
        'project_user_id' => $secondProjectUser->id,
    ]);

    $component->call('updateTableColumnState', $column, $milestone->getKey(), '');

    assertDatabaseMissing('milestone_user', [
        'milestone_id' => $milestone->id,
        'role_id' => $role->id,
    ]);
});

test('responsibility matrix edits and deletes a milestone row', function () {
    $project = Project::factory()->create();
    $milestone = Milestone::factory()->create(['project_id' => $project->id]);

    $component = Livewire::test(ResponsibilityMatrixRelationManager::class, [
        'ownerRecord' => $project,
        'pageClass' => EditProject::class,
    ])
        ->assertCanSeeTableRecords([$milestone]);

    $component
        ->callTableAction('edit', $milestone, data: ['name' => 'Renamed milestone'])
        ->assertHasNoTableActionErrors();

    assertDatabaseHas('milestones', [
        'id' => $milestone->id,
        'name' => 'Renamed milestone',
    ]);

    $component
        ->callTableAction('delete', $milestone)
        ->assertHasNoTableActionErrors();

    assertDatabaseMissing('milestones', ['id' => $milestone->id]);
});
