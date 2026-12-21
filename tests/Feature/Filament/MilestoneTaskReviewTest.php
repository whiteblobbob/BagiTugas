<?php

use App\Filament\Resources\Milestones\Pages\ViewMilestone;
use App\Filament\Resources\Milestones\RelationManagers\MilestoneTasksRelationManager;
use App\Livewire\CommentThread;
use App\Models\Milestone;
use App\Models\MilestoneTask;
use App\Models\MilestoneUser;
use App\Models\Project;
use App\Models\ProjectUser;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Livewire\Livewire;

use function Pest\Laravel\assertDatabaseHas;

function assignMilestoneRole(Project $project, Milestone $milestone, User $user, Role $role): MilestoneUser
{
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

function milestoneTasksRelationManager(Milestone $milestone)
{
    return Livewire::test(MilestoneTasksRelationManager::class, [
        'ownerRecord' => $milestone,
        'pageClass' => ViewMilestone::class,
    ]);
}

test('a milestone exposes the tasks of its role assignments', function () {
    $project = Project::factory()->create();
    $milestone = Milestone::factory()->create(['project_id' => $project->id]);
    $assignment = assignMilestoneRole($project, $milestone, User::factory()->create(), Role::factory()->create());
    $task = MilestoneTask::factory()->create(['milestone_user_id' => $assignment->id]);

    expect($milestone->tasks()->pluck('milestone_tasks.id')->all())->toBe([$task->id]);
});

test('a member only sees the tasks of their own role in a milestone', function () {
    $member = User::factory()->create();
    $this->actingAs($member);

    $project = Project::factory()->create();
    $milestone = Milestone::factory()->create(['project_id' => $project->id]);

    $ownAssignment = assignMilestoneRole($project, $milestone, $member, Role::factory()->create());
    $otherAssignment = assignMilestoneRole($project, $milestone, User::factory()->create(), Role::factory()->create());

    $ownTask = MilestoneTask::factory()->create(['milestone_user_id' => $ownAssignment->id]);
    $otherTask = MilestoneTask::factory()->create(['milestone_user_id' => $otherAssignment->id]);

    milestoneTasksRelationManager($milestone)
        ->assertCanSeeTableRecords([$ownTask])
        ->assertCanNotSeeTableRecords([$otherTask]);
});

test('the project lead sees every role task in a milestone', function () {
    $lead = User::factory()->projectLead()->create();
    $this->actingAs($lead);

    $project = Project::factory()->create(['project_lead_id' => $lead->id]);
    $milestone = Milestone::factory()->create(['project_id' => $project->id]);

    $firstAssignment = assignMilestoneRole($project, $milestone, User::factory()->create(), Role::factory()->create());
    $secondAssignment = assignMilestoneRole($project, $milestone, User::factory()->create(), Role::factory()->create());

    $firstTask = MilestoneTask::factory()->create(['milestone_user_id' => $firstAssignment->id]);
    $secondTask = MilestoneTask::factory()->create(['milestone_user_id' => $secondAssignment->id]);

    milestoneTasksRelationManager($milestone)
        ->assertCanSeeTableRecords([$firstTask, $secondTask]);
});

test('a member can add a task to their own role from the milestone', function () {
    $member = User::factory()->create();
    $this->actingAs($member);

    $project = Project::factory()->create();
    $milestone = Milestone::factory()->create(['project_id' => $project->id]);
    $assignment = assignMilestoneRole($project, $milestone, $member, Role::factory()->create());

    milestoneTasksRelationManager($milestone)
        ->callTableAction('create', data: ['name' => 'My task'])
        ->assertHasNoTableActionErrors();

    assertDatabaseHas('milestone_tasks', [
        'milestone_user_id' => $assignment->id,
        'name' => 'My task',
        'status' => 'TODO',
    ]);
});

test('a member without a milestone role cannot add tasks', function () {
    $this->actingAs(User::factory()->create());

    $project = Project::factory()->create();
    $milestone = Milestone::factory()->create(['project_id' => $project->id]);

    milestoneTasksRelationManager($milestone)
        ->assertTableActionHidden('create');
});

test('the task owner requests review and the project lead accepts the work', function () {
    $lead = User::factory()->projectLead()->create();
    $member = User::factory()->create();

    $project = Project::factory()->create(['project_lead_id' => $lead->id]);
    $milestone = Milestone::factory()->create(['project_id' => $project->id]);
    $assignment = assignMilestoneRole($project, $milestone, $member, Role::factory()->create());
    $task = MilestoneTask::factory()->create(['milestone_user_id' => $assignment->id]);

    $this->actingAs($member);

    Livewire::test(CommentThread::class, ['subjectType' => 'task', 'subjectId' => $task->id])
        ->assertSee('Request review')
        ->call('requestReview');

    expect($task->fresh()->status)->toBe('IN_REVIEW');

    $this->actingAs($lead);

    Livewire::test(CommentThread::class, ['subjectType' => 'task', 'subjectId' => $task->id])
        ->assertSee('Accept')
        ->assertSee('Reject')
        ->call('accept');

    expect($task->fresh()->status)->toBe('FINISHED');
});

test('the project lead can reject work and send it back to progress', function () {
    $lead = User::factory()->projectLead()->create();
    $member = User::factory()->create();

    $project = Project::factory()->create(['project_lead_id' => $lead->id]);
    $milestone = Milestone::factory()->create(['project_id' => $project->id]);
    $assignment = assignMilestoneRole($project, $milestone, $member, Role::factory()->create());
    $task = MilestoneTask::factory()->create([
        'milestone_user_id' => $assignment->id,
        'status' => 'IN_REVIEW',
    ]);

    $this->actingAs($lead);

    Livewire::test(CommentThread::class, ['subjectType' => 'task', 'subjectId' => $task->id])
        ->call('reject');

    expect($task->fresh()->status)->toBe('IN_PROGRESS');
});

test('only managers and the project lead can review a task', function () {
    $lead = User::factory()->projectLead()->create();
    $member = User::factory()->create();

    $project = Project::factory()->create(['project_lead_id' => $lead->id]);
    $milestone = Milestone::factory()->create(['project_id' => $project->id]);
    $assignment = assignMilestoneRole($project, $milestone, $member, Role::factory()->create());
    $task = MilestoneTask::factory()->create(['milestone_user_id' => $assignment->id]);

    expect(Gate::forUser($lead)->allows('review', $task))->toBeTrue()
        ->and(Gate::forUser($member)->allows('review', $task))->toBeFalse();
});

test('a manager cannot request review and can only accept or reject', function () {
    $manager = User::factory()->manager()->create();
    $member = User::factory()->create();

    $project = Project::factory()->create();
    $milestone = Milestone::factory()->create(['project_id' => $project->id]);
    $assignment = assignMilestoneRole($project, $milestone, $member, Role::factory()->create());
    $task = MilestoneTask::factory()->create(['milestone_user_id' => $assignment->id]);

    $this->actingAs($manager);

    Livewire::test(CommentThread::class, ['subjectType' => 'task', 'subjectId' => $task->id])
        ->assertDontSee('Request review')
        ->call('requestReview')
        ->assertForbidden();

    expect($task->fresh()->status)->toBe('TODO');

    $task->update(['status' => 'IN_REVIEW']);

    Livewire::test(CommentThread::class, ['subjectType' => 'task', 'subjectId' => $task->id])
        ->assertSee('Accept')
        ->assertSee('Reject')
        ->call('reject');

    expect($task->fresh()->status)->toBe('IN_PROGRESS');
});

test('a member can comment on their own task', function () {
    $member = User::factory()->create();
    $this->actingAs($member);

    $project = Project::factory()->create();
    $milestone = Milestone::factory()->create(['project_id' => $project->id]);
    $assignment = assignMilestoneRole($project, $milestone, $member, Role::factory()->create());
    $task = MilestoneTask::factory()->create(['milestone_user_id' => $assignment->id]);

    Livewire::test(CommentThread::class, ['subjectType' => 'task', 'subjectId' => $task->id])
        ->set('text', 'Ready for review')
        ->call('addComment')
        ->assertHasNoErrors();

    assertDatabaseHas('milestone_task_comments', [
        'milestone_task_id' => $task->id,
        'user_id' => $member->id,
        'text' => 'Ready for review',
    ]);
});

test('a manager can comment on a milestone', function () {
    $manager = User::factory()->manager()->create();
    $this->actingAs($manager);

    $project = Project::factory()->create();
    $milestone = Milestone::factory()->create(['project_id' => $project->id]);

    Livewire::test(CommentThread::class, ['subjectType' => 'milestone', 'subjectId' => $milestone->id])
        ->set('text', 'Milestone notes')
        ->call('addComment')
        ->assertHasNoErrors();

    assertDatabaseHas('milestone_comments', [
        'milestone_id' => $milestone->id,
        'user_id' => $manager->id,
        'text' => 'Milestone notes',
    ]);
});
