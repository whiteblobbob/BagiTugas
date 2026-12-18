<?php

namespace App\Filament\Resources\MilestoneTasks\Pages;

use App\Filament\Resources\MilestoneTasks\MilestoneTaskResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;
use Filament\Support\Enums\Width;

class EditMilestoneTask extends EditRecord
{
    protected static string $resource = MilestoneTaskResource::class;

    public function getMaxContentWidth(): Width|string|null
    {
        return Width::ThreeExtraLarge;
    }

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
