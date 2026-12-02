<?php

namespace App\Filament\Resources\MilestoneTasks\Schemas;

use App\Models\MilestoneTask;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class MilestoneTaskForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('milestone_user_id')
                    ->relationship('milestoneUser', 'id')
                    ->searchable()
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
            ]);
    }
}
