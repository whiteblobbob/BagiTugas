<?php

use App\Filament\Pages\Dashboard;
use App\Filament\Widgets\TasksToDo;
use App\Filament\Widgets\TasksToDoOverview;
use App\Filament\Widgets\UniqueClientsOverview;
use App\Models\Milestone;
use App\Models\MilestoneTask;
use App\Models\MilestoneUser;
use App\Models\Project;
use App\Models\ProjectUser;
use App\Models\Role;
use App\Models\User;
use Livewire\Livewire;

function createDashboardAssignment(Project $project, Milestone $milestone, User $user): MilestoneUser
{
    $role = Role::factory()->create();
    $project->workers()->attach($user, ['role_id' => $role->id]);

    $projectUser = ProjectUser::query()
        ->where('project_id', $project->id)
        ->where('user_id', $user->id)
        ->firstOrFail();

    return MilestoneUser::create([
        'milestone_id' => $milestone->id,
        'project_user_id' => $projectUser->id,
        'role_id' => $role->id,
    ]);
}

test('dashboard shows the total number of unique clients', function () {
    $this->actingAs(User::factory()->manager()->create());

    Project::factory()->create(['client_name' => 'Acme']);
    Project::factory()->create(['client_name' => 'Acme']);
    Project::factory()->create(['client_name' => 'Globex']);

    Livewire::test(UniqueClientsOverview::class)
        ->assertSee('Total Unique Clients')
        ->assertSee('2');
});

test('tasks to do counts only the current users unfinished tasks', function () {
    $user = User::factory()->create();
    $other = User::factory()->create();
    $this->actingAs($user);

    $project = Project::factory()->create();
    $milestone = Milestone::factory()->create(['project_id' => $project->id]);

    $assignment = createDashboardAssignment($project, $milestone, $user);
    MilestoneTask::factory()->create(['milestone_user_id' => $assignment->id, 'status' => 'TODO']);
    MilestoneTask::factory()->create(['milestone_user_id' => $assignment->id, 'status' => 'IN_PROGRESS']);
    MilestoneTask::factory()->create(['milestone_user_id' => $assignment->id, 'status' => 'IN_REVIEW']);
    MilestoneTask::factory()->create(['milestone_user_id' => $assignment->id, 'status' => 'FINISHED']);

    $otherAssignment = createDashboardAssignment($project, $milestone, $other);
    MilestoneTask::factory()->create(['milestone_user_id' => $otherAssignment->id, 'status' => 'TODO']);

    Livewire::test(TasksToDoOverview::class)
        ->assertSee('Tasks to Do')
        ->assertSee('3');
});

test('tasks to do table shows the current users unfinished tasks grouped by project', function () {
    $user = User::factory()->create();
    $other = User::factory()->create();
    $this->actingAs($user);

    $firstProject = Project::factory()->create(['name' => 'Alpha Project']);
    $firstMilestone = Milestone::factory()->create(['project_id' => $firstProject->id]);
    $firstAssignment = createDashboardAssignment($firstProject, $firstMilestone, $user);

    $todoTask = MilestoneTask::factory()->create([
        'milestone_user_id' => $firstAssignment->id,
        'name' => 'Todo Task',
        'status' => 'TODO',
    ]);
    $finishedTask = MilestoneTask::factory()->create([
        'milestone_user_id' => $firstAssignment->id,
        'name' => 'Finished Task',
        'status' => 'FINISHED',
    ]);

    $otherAssignment = createDashboardAssignment($firstProject, $firstMilestone, $other);
    $otherTask = MilestoneTask::factory()->create([
        'milestone_user_id' => $otherAssignment->id,
        'name' => 'Other User Task',
        'status' => 'TODO',
    ]);

    $secondProject = Project::factory()->create(['name' => 'Beta Project']);
    $secondMilestone = Milestone::factory()->create(['project_id' => $secondProject->id]);
    $secondAssignment = createDashboardAssignment($secondProject, $secondMilestone, $user);
    $inProgressTask = MilestoneTask::factory()->create([
        'milestone_user_id' => $secondAssignment->id,
        'name' => 'In Progress Task',
        'status' => 'IN_PROGRESS',
    ]);

    Livewire::test(TasksToDo::class)
        ->assertCanSeeTableRecords([$todoTask, $inProgressTask])
        ->assertCanNotSeeTableRecords([$finishedTask, $otherTask])
        ->assertSee('Alpha Project')
        ->assertSee('Beta Project');
});

test('dashboard uses a responsive four column grid', function () {
    $this->actingAs(User::factory()->manager()->create());

    $component = Livewire::test(Dashboard::class);

    expect($component->instance()->getColumns())->toBe([
        'sm' => 2,
        'lg' => 4,
    ]);
});
