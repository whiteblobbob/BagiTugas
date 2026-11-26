<?php

namespace App\Filament\Resources\MilestoneTasks\Pages;

use App\Filament\Resources\MilestoneTasks\MilestoneTaskResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListMilestoneTasks extends ListRecords
{
    protected static string $resource = MilestoneTaskResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
