<?php

use App\Filament\Pages\Dashboard;
use App\Filament\Resources\Milestones\MilestoneResource;
use App\Filament\Resources\Milestones\Pages\ListMilestones;
use App\Filament\Resources\Milestones\Pages\ViewMilestone;
use App\Filament\Resources\Milestones\RelationManagers\MilestoneTasksRelationManager;
use App\Filament\Resources\MilestoneTasks\MilestoneTaskResource;
use App\Filament\Resources\MilestoneTasks\Pages\ListMilestoneTasks;
use App\Filament\Resources\Projects\Pages\EditProject;
use App\Filament\Resources\Projects\Pages\ListProjects;
use App\Filament\Resources\Projects\Pages\ViewProject;
use App\Filament\Resources\Projects\ProjectResource;
use App\Filament\Resources\Projects\RelationManagers\LinksRelationManager;
use App\Filament\Resources\Projects\RelationManagers\UsersRelationManager;
use App\Filament\Resources\Roles\Pages\ListRoles;
use App\Filament\Resources\Roles\RoleResource;
use App\Filament\Resources\Users\Pages\ListUsers;
use App\Filament\Resources\Users\Pages\ViewUser;
use App\Filament\Resources\Users\UserResource;
use App\Filament\Widgets\TasksToDo;
use App\Filament\Widgets\UpcomingProjects;
use App\Models\Milestone;
use App\Models\Project;
use App\Models\User;
use Livewire\Livewire;

beforeEach(function () {
    $this->actingAs(User::factory()->techSupport()->create());
});

test('list and dashboard tables stack on mobile', function (string $component) {
    $table = Livewire::test($component)->instance()->getTable();

    expect($table->isStackedOnMobile())->toBeTrue();
})->with([
    ListProjects::class,
    ListMilestones::class,
    ListMilestoneTasks::class,
    ListUsers::class,
    ListRoles::class,
    UpcomingProjects::class,
    TasksToDo::class,
]);

test('navigation uses overview, delivery, and administration groups', function () {
    expect(Dashboard::getNavigationGroup())->toBe('Overview')
        ->and(ProjectResource::getNavigationGroup())->toBe('Delivery')
        ->and(MilestoneResource::getNavigationGroup())->toBe('Delivery')
        ->and(MilestoneTaskResource::getNavigationGroup())->toBe('Delivery')
        ->and(UserResource::getNavigationGroup())->toBe('Administration')
        ->and(RoleResource::getNavigationGroup())->toBe('Administration');
});

test('relation manager tables stack on mobile', function () {
    $project = Project::factory()->create();

    foreach ([UsersRelationManager::class, LinksRelationManager::class] as $relationManager) {
        $table = Livewire::test($relationManager, [
            'ownerRecord' => $project,
            'pageClass' => EditProject::class,
        ])->instance()->getTable();

        expect($table->isStackedOnMobile())->toBeTrue();
    }

    $milestone = Milestone::factory()->create(['project_id' => $project->id]);
    $table = Livewire::test(MilestoneTasksRelationManager::class, [
        'ownerRecord' => $milestone,
        'pageClass' => ViewMilestone::class,
    ])->instance()->getTable();

    expect($table->isStackedOnMobile())->toBeTrue();
});

test('view pages use the record name as heading', function () {
    $project = Project::factory()->create(['name' => 'Website Redesign']);
    $user = User::factory()->create(['name' => 'Rina Pratama']);

    expect(Livewire::test(ViewProject::class, ['record' => $project->getRouteKey()])->instance()->getTitle())
        ->toBe('Website Redesign')
        ->and(Livewire::test(ViewUser::class, ['record' => $user->getRouteKey()])->instance()->getTitle())
        ->toBe('Rina Pratama');
});
