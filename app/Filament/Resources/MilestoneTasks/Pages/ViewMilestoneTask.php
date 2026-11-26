<?php

namespace App\Filament\Resources\MilestoneTasks\Pages;

use App\Filament\Resources\MilestoneTasks\MilestoneTaskResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewMilestoneTask extends ViewRecord
{
    protected static string $resource = MilestoneTaskResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
