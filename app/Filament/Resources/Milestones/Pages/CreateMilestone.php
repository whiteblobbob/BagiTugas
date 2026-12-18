<?php

namespace App\Filament\Resources\Milestones\Pages;

use App\Filament\Resources\Milestones\MilestoneResource;
use Filament\Resources\Pages\CreateRecord;
use Filament\Support\Enums\Width;

class CreateMilestone extends CreateRecord
{
    protected static string $resource = MilestoneResource::class;

    public function getMaxContentWidth(): Width|string|null
    {
        return Width::ThreeExtraLarge;
    }
}
