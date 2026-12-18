<?php

namespace App\Filament\Widgets;

use App\Models\MilestoneTask;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Grouping\Group;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;

class TasksToDo extends TableWidget
{
    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->heading('Tasks to Do')
            ->query(fn (): Builder => MilestoneTask::query()
                ->assignedTo(auth()->user())
                ->unfinished()
                ->with(['milestoneUser.role', 'milestoneUser.milestone.project']))
            ->groups([
                Group::make('milestoneUser.milestone.project.name')
                    ->label('Project')
                    ->collapsible(),
            ])
            ->defaultGroup('milestoneUser.milestone.project.name')
            ->columns([
                TextColumn::make('name')
                    ->searchable(),
                TextColumn::make('milestoneUser.milestone.project.name')
                    ->label('Project')
                    ->badge(),
                TextColumn::make('milestoneUser.milestone.name')
                    ->label('Milestone'),
                TextColumn::make('milestoneUser.role.name')
                    ->label('Role')
                    ->badge(),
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
            ]);
    }
}
