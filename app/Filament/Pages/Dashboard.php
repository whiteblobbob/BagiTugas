<?php

namespace App\Filament\Pages;

use Filament\Pages\Dashboard as BaseDashboard;

class Dashboard extends BaseDashboard
{
    protected static string|\UnitEnum|null $navigationGroup = 'Overview';

    protected static ?int $navigationSort = 1;

    public function getColumns(): int|array
    {
        return [
            'sm' => 2,
            'lg' => 4,
        ];
    }
}
