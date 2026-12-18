<?php

namespace App\Filament\Widgets;

use App\Models\MilestoneTask;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class TasksToDoOverview extends StatsOverviewWidget
{
    protected int|string|array $columnSpan = 1;

    protected function getStats(): array
    {
        $user = auth()->user();

        $tasks = $user
            ? MilestoneTask::query()->assignedTo($user)->unfinished()->count()
            : 0;

        return [
            Stat::make('Tasks to Do', $tasks),
        ];
    }
}
