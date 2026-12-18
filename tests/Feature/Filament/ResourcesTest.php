<?php

use App\Filament\Resources\Projects\Pages\EditProject;
use App\Filament\Resources\Projects\RelationManagers\UsersRelationManager;
use App\Filament\Resources\Users\Pages\EditUser;
use App\Filament\Resources\Users\Pages\ListUsers;
use App\Models\Project;
use App\Models\Role;
use App\Models\User;
use Filament\Actions\AttachAction;
use Filament\Actions\EditAction;
use Livewire\Livewire;

beforeEach(function () {
    $this->actingAs(User::factory()->techSupport()->create());
});

test('user roles are shown and editable in the users resource', function () {
    $role = Role::factory()->create(['name' => 'Backend Engineer']);
    $user = User::factory()->create();
    $user->roles()->attach($role);

    Livewire::test(ListUsers::class)
        ->assertCanSeeTableRecords([$user])
        ->assertTableColumnStateSet('roles.name', ['Backend Engineer'], $user);

    $newRole = Role::factory()->create(['name' => 'QA Engineer']);

    Livewire::test(EditUser::class, ['record' => $user->getRouteKey()])
        ->assertFormSet(['roles' => [$role->id]])
        ->fillForm(['roles' => [$newRole->id]])
        ->call('save')
        ->assertHasNoFormErrors();

    expect($user->fresh()->roles->pluck('id')->all())->toBe([$newRole->id]);
});

test('worker roles are shown and editable in the projects resource', function () {
    $role = Role::factory()->create(['name' => 'UI/UX Designer']);
    $project = Project::factory()->create();
    $worker = User::factory()->create();
    $project->workers()->attach($worker, ['role_id' => $role->id]);

    $newRole = Role::factory()->create(['name' => 'Backend Engineer']);

    Livewire::test(UsersRelationManager::class, [
        'ownerRecord' => $project,
        'pageClass' => EditProject::class,
    ])
        ->assertCanSeeTableRecords([$worker])
        ->assertTableColumnStateSet('pivot.role.name', 'UI/UX Designer', $worker)
        ->callTableAction(EditAction::class, $worker, data: ['role_id' => $newRole->id])
        ->assertHasNoTableActionErrors();

    expect($project->workers()->find($worker->id)->pivot->role_id)->toBe($newRole->id);
});

test('a user can be attached to a project with a project role', function () {
    $role = Role::factory()->create(['name' => 'QA Engineer']);
    $project = Project::factory()->create();
    $worker = User::factory()->create();

    Livewire::test(UsersRelationManager::class, [
        'ownerRecord' => $project,
        'pageClass' => EditProject::class,
    ])
        ->callTableAction(AttachAction::class, data: [
            'recordId' => $worker->getKey(),
            'role_id' => $role->getKey(),
        ])
        ->assertHasNoTableActionErrors();

    expect($project->workers()->find($worker->id)->pivot->role_id)->toBe($role->id);
});
