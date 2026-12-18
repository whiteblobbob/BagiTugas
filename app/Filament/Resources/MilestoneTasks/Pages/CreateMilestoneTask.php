<?php

namespace App\Filament\Resources\MilestoneTasks\Pages;

use App\Filament\Resources\MilestoneTasks\MilestoneTaskResource;
use Filament\Resources\Pages\CreateRecord;
use Filament\Support\Enums\Width;

class CreateMilestoneTask extends CreateRecord
{
    protected static string $resource = MilestoneTaskResource::class;

    public function getMaxContentWidth(): Width|string|null
    {
        return Width::ThreeExtraLarge;
    }
}
