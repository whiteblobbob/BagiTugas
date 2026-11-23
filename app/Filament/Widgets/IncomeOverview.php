<?php

namespace App\Filament\Widgets;

use App\Models\Project;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Number;

class IncomeOverview extends StatsOverviewWidget
{
    protected int | string | array $columnSpan = 1;

    protected function getStats(): array
    {
        $income = Project::sum('budget');

        return [
            Stat::make('Income', "Rp" . Number::abbreviate($income, 2)),
        ];
    }
}
