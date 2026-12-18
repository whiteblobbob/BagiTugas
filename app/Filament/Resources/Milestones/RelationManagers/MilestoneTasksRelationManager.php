<?php

namespace App\Filament\Resources\Milestones\RelationManagers;

use App\Filament\Resources\MilestoneTasks\MilestoneTaskResource;
use App\Models\MilestoneUser;
use App\Models\User;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Grouping\Group;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class MilestoneTasksRelationManager extends RelationManager
{
    protected static string $relationship = 'tasks';

    protected static ?string $title = 'Tasks';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                Select::make('milestone_user_id')
                    ->label('Role')
                    ->options($this->milestoneUserOptions())
                    ->default(fn (): ?string => $this->ownMilestoneUserId())
                    ->disabled(fn (): bool => ! $this->canManageMilestone(auth()->user()))
                    ->dehydrated()
                    ->required()
                    ->visible(fn (string $operation): bool => $operation === 'create'),
                Select::make('status')
                    ->options([
                        'TODO' => 'TODO',
                        'IN_PROGRESS' => 'IN_PROGRESS',
                        'IN_REVIEW' => 'IN_REVIEW',
                        'FINISHED' => 'FINISHED',
                    ])
                    ->required()
                    ->visible(fn (string $operation): bool => $operation === 'edit' && $this->canManageMilestone(auth()->user())),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('name')
            ->modifyQueryUsing(function (Builder $query): Builder {
                $query->with(['milestoneUser.role', 'milestoneUser.projectUser.user']);

                if (! $this->canManageMilestone(auth()->user())) {
                    $query->whereHas(
                        'milestoneUser.projectUser',
                        fn (Builder $query) => $query->where('user_id', auth()->id()),
                    );
                }

                return $query;
            })
            ->groups([
                Group::make('milestoneUser.role.name')
                    ->label('')
                    ->collapsible(),
            ])
            ->defaultGroup('milestoneUser.role.name')
            ->stackedOnMobile()
            ->columns([
                TextColumn::make('name')
                    ->weight('medium')
                    ->searchable(),
                TextColumn::make('milestoneUser.role.name')
                    ->label('Role')
                    ->badge()
                    ->color('gray'),
                TextColumn::make('milestoneUser.projectUser.user.name')
                    ->label('Assigned to')
                    ->color('gray'),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'IN_PROGRESS' => 'warning',
                        'IN_REVIEW' => 'info',
                        'FINISHED' => 'success',
                        default => 'gray',
                    }),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->headerActions([
                CreateAction::make()
                    ->authorize(fn (): bool => $this->canCreateTask()),
            ])
            ->recordActions([
                ViewAction::make()
                    ->url(fn ($record): string => MilestoneTaskResource::getUrl('view', ['record' => $record])),
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }

    protected function canCreateTask(): bool
    {
        return $this->canManageMilestone(auth()->user())
            || $this->ownMilestoneUserId() !== null;
    }

    protected function canManageMilestone(?User $user): bool
    {
        if (! $user) {
            return false;
        }

        $milestone = $this->getOwnerRecord();

        return $user->isTechSupport()
            || $user->isManager()
            || ($user->isProjectLead() && $milestone->project->project_lead_id === $user->getKey());
    }

    /**
     * @return array<string, string>
     */
    protected function milestoneUserOptions(): array
    {
        return $this->getOwnerRecord()
            ->assignedMembers()
            ->with(['role', 'projectUser.user'])
            ->get()
            ->mapWithKeys(fn (MilestoneUser $assignment): array => [
                $assignment->getKey() => "{$assignment->role->name} — {$assignment->projectUser->user->name}",
            ])
            ->all();
    }

    protected function ownMilestoneUserId(): ?string
    {
        return $this->getOwnerRecord()
            ->assignedMembers()
            ->whereHas(
                'projectUser',
                fn (Builder $query) => $query->where('user_id', auth()->id()),
            )
            ->value('id');
    }
}
