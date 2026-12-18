<?php

namespace App\Filament\Resources\Projects\RelationManagers;

use App\Filament\Resources\Milestones\MilestoneResource;
use App\Models\Milestone;
use App\Models\MilestoneUser;
use App\Models\ProjectUser;
use App\Models\Role;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\SelectColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Gate;

class ResponsibilityMatrixRelationManager extends RelationManager
{
    protected static string $relationship = 'milestones';

    protected static ?string $title = 'Responsibility Matrix';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
            ]);
    }

    public function table(Table $table): Table
    {
        $roles = $this->roles();
        $members = $this->members();

        return $table
            ->headerActions([
                CreateAction::make()
                    ->authorize(fn (): bool => Gate::allows('create', [Milestone::class, $this->getOwnerRecord()])),
            ])
            ->recordTitleAttribute('name')
            ->modifyQueryUsing(fn (Builder $query): Builder => $query->with('assignedMembers'))
            ->columns([
                TextColumn::make('name')
                    ->label('Milestone')
                    ->weight('medium')
                    ->searchable(),
                ...$roles->map(fn (Role $role): SelectColumn => SelectColumn::make("role_{$role->id}")
                    ->label($role->name)
                    ->options($members[$role->id] ?? [])
                    ->state(fn (Milestone $record): ?string => $record->assignedMembers
                        ->firstWhere('role_id', $role->id)?->project_user_id)
                    ->updateStateUsing(fn (Milestone $record, ?string $state): mixed => $this->assign($record, $role, $state))
                    ->placeholder('—'),
                )->all(),
            ])
            ->recordActions([
                ViewAction::make()
                    ->url(fn (Milestone $record): string => MilestoneResource::getUrl('view', ['record' => $record])),
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }

    /**
     * Write the inline select value to `milestone_user` instead of the milestone row.
     */
    protected function assign(Milestone $milestone, Role $role, ?string $projectUserId): void
    {
        $assignment = MilestoneUser::query()
            ->where('milestone_id', $milestone->getKey())
            ->where('role_id', $role->getKey())
            ->first();

        if (blank($projectUserId)) {
            $assignment?->delete();

            return;
        }

        if (! array_key_exists($projectUserId, $this->members()[$role->getKey()] ?? [])) {
            return;
        }

        if ($assignment) {
            $assignment->update(['project_user_id' => $projectUserId]);

            return;
        }

        MilestoneUser::create([
            'milestone_id' => $milestone->getKey(),
            'project_user_id' => $projectUserId,
            'role_id' => $role->getKey(),
        ]);
    }

    /**
     * @return Collection<int, Role>
     */
    protected function roles(): Collection
    {
        $roleIds = ProjectUser::query()
            ->where('project_id', $this->getOwnerRecord()->getKey())
            ->whereNotNull('role_id')
            ->distinct()
            ->pluck('role_id');

        return Role::query()
            ->whereIn('id', $roleIds)
            ->orderBy('name')
            ->get();
    }

    /**
     * Project users grouped by their project role.
     *
     * @return array<string, array<string, string>>
     */
    protected function members(): array
    {
        return ProjectUser::query()
            ->where('project_id', $this->getOwnerRecord()->getKey())
            ->whereNotNull('role_id')
            ->with('user')
            ->get()
            ->groupBy('role_id')
            ->map(fn (Collection $projectUsers): array => $projectUsers
                ->mapWithKeys(fn (ProjectUser $projectUser): array => [
                    $projectUser->getKey() => $projectUser->user->name,
                ])
                ->all())
            ->all();
    }
}
