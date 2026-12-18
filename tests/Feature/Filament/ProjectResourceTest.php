<?php

use App\Filament\Resources\Projects\Pages\CreateProject;
use App\Filament\Resources\Projects\Pages\EditProject;
use App\Filament\Resources\Projects\Pages\ViewProject;
use App\Filament\Resources\Projects\RelationManagers\LinksRelationManager;
use App\Models\LinkProject;
use App\Models\Project;
use App\Models\User;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Livewire\Livewire;

use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\assertDatabaseMissing;

beforeEach(function () {
    $this->actingAs(User::factory()->manager()->create());
});

function projectFormData(array $overrides = []): array
{
    return [
        'name' => 'Test Project',
        'client_name' => 'Acme',
        'budget' => 10000,
        'deadline' => today()->addWeek()->toDateString(),
        ...$overrides,
    ];
}

test('project lead options only include project leads', function () {
    $lead = User::factory()->projectLead()->create(['name' => 'Alice Lead']);
    $member = User::factory()->create(['name' => 'Bob Member']);

    Livewire::test(CreateProject::class)
        ->assertFormFieldExists('project_lead_id', function (Select $field) use ($lead, $member): bool {
            $options = $field->getOptions();

            return array_key_exists($lead->getKey(), $options)
                && ! array_key_exists($member->getKey(), $options);
        });
});

test('project lead options are limited to five initial records', function () {
    User::factory()->projectLead()->count(6)->create();

    Livewire::test(CreateProject::class)
        ->assertFormFieldExists('project_lead_id', fn (Select $field): bool => count($field->getOptions()) === 5);
});

test('a non project lead cannot be assigned as project lead', function () {
    $member = User::factory()->create();

    Livewire::test(CreateProject::class)
        ->fillForm(projectFormData(['project_lead_id' => $member->getKey()]))
        ->call('create')
        ->assertHasFormErrors(['project_lead_id']);
});

test('a project created in filament is always planning', function () {
    $lead = User::factory()->projectLead()->create();

    Livewire::test(CreateProject::class)
        ->fillForm(projectFormData([
            'project_lead_id' => $lead->getKey(),
            'status' => 'IN_PROGRESS',
        ]))
        ->call('create')
        ->assertHasNoFormErrors();

    assertDatabaseHas('projects', [
        'name' => 'Test Project',
        'project_lead_id' => $lead->getKey(),
        'status' => 'PLANNING',
    ]);
});

test('a project deadline cannot be in the past in filament', function () {
    Livewire::test(CreateProject::class)
        ->fillForm(projectFormData(['deadline' => today()->subDay()->toDateString()]))
        ->call('create')
        ->assertHasFormErrors(['deadline']);
});

test('project status can be changed when editing', function () {
    $project = Project::factory()->create(['status' => 'PLANNING']);

    Livewire::test(EditProject::class, ['record' => $project->getRouteKey()])
        ->fillForm(['status' => 'IN_PROGRESS'])
        ->call('save')
        ->assertHasNoFormErrors();

    expect($project->fresh()->status)->toBe('IN_PROGRESS');
});

test('project links can be created updated and deleted', function () {
    $project = Project::factory()->create();
    $link = LinkProject::factory()->create([
        'project_id' => $project->id,
        'link' => 'https://example.com',
    ]);

    $component = Livewire::test(LinksRelationManager::class, [
        'ownerRecord' => $project,
        'pageClass' => EditProject::class,
    ])
        ->assertCanSeeTableRecords([$link])
        ->callTableAction(CreateAction::class, data: ['link' => 'https://filament.test'])
        ->assertHasNoTableActionErrors()
        ->callTableAction(EditAction::class, $link, data: ['link' => 'https://updated.test'])
        ->assertHasNoTableActionErrors();

    assertDatabaseHas('link_projects', [
        'project_id' => $project->id,
        'link' => 'https://filament.test',
    ]);
    assertDatabaseHas('link_projects', [
        'id' => $link->id,
        'link' => 'https://updated.test',
    ]);

    $component
        ->callTableAction(DeleteAction::class, $link)
        ->assertHasNoTableActionErrors();

    assertDatabaseMissing('link_projects', ['id' => $link->id]);
});

test('project links must be valid http urls', function () {
    $project = Project::factory()->create();

    Livewire::test(LinksRelationManager::class, [
        'ownerRecord' => $project,
        'pageClass' => EditProject::class,
    ])
        ->callTableAction(CreateAction::class, data: ['link' => 'javascript:alert(1)'])
        ->assertHasTableActionErrors(['link']);
});

test('workers can view project links but cannot manage them', function () {
    $project = Project::factory()->create();
    $link = LinkProject::factory()->create(['project_id' => $project->id]);
    $worker = User::factory()->create();
    $project->workers()->attach($worker);

    $this->actingAs($worker);

    Livewire::test(LinksRelationManager::class, [
        'ownerRecord' => $project,
        'pageClass' => ViewProject::class,
    ])
        ->assertCanSeeTableRecords([$link])
        ->assertTableActionHidden(CreateAction::class)
        ->assertTableActionHidden(EditAction::class, $link)
        ->assertTableActionHidden(DeleteAction::class, $link);
});
