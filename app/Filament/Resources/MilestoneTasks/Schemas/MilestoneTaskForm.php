<?php

namespace App\Filament\Resources\MilestoneTasks\Schemas;

use App\Models\MilestoneTask;
use App\Models\MilestoneUser;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;

class MilestoneTaskForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Task details')
                    ->columnSpanFull()
                    ->schema([
                        Select::make('milestone_user_id')
                            ->label('Milestone User')
                            ->relationship(
                                'milestoneUser',
                                'id',
                                modifyQueryUsing: fn (Builder $query) => $query->with(['role', 'projectUser.user']),
                            )
                            ->getOptionLabelFromRecordUsing(fn (MilestoneUser $record): string => "{$record->role->name} — {$record->projectUser->user->name}")
                            ->options(fn (): array => MilestoneUser::query()
                                ->with(['role', 'projectUser.user'])
                                ->limit(5)
                                ->get()
                                ->mapWithKeys(fn (MilestoneUser $record): array => [
                                    $record->getKey() => "{$record->role->name} — {$record->projectUser->user->name}",
                                ])
                                ->all())
                            ->searchable()
                            ->preload()
                            ->required(),
                        TextInput::make('name')
                            ->required(),
                        Select::make('status')
                            ->options(function (?MilestoneTask $record): array {
                                $options = [
                                    'TODO' => 'TODO',
                                    'IN_PROGRESS' => 'IN_PROGRESS',
                                    'IN_REVIEW' => 'IN_REVIEW',
                                    'FINISHED' => 'FINISHED',
                                ];

                                $user = auth()->user();
                                $canManage = $user?->isTechSupport()
                                    || $user?->isManager()
                                    || ($user?->isProjectLead()
                                        && $record?->milestoneUser?->milestone?->project?->project_lead_id === $user->getKey());

                                if (! $canManage) {
                                    unset($options['FINISHED']);
                                }

                                return $options;
                            })
                            ->default('TODO')
                            ->required(),
                    ]),
            ]);
    }
}
