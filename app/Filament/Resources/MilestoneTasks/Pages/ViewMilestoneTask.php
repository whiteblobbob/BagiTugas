<?php

namespace App\Filament\Resources\MilestoneTasks\Pages;

use App\Filament\Resources\MilestoneTasks\MilestoneTaskResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;
use Livewire\Attributes\On;

class ViewMilestoneTask extends ViewRecord
{
    protected static string $resource = MilestoneTaskResource::class;

    public function getTitle(): string
    {
        return $this->getRecord()->name;
    }

    #[On('milestone-task-status-updated')]
    public function refreshStatus(): void
    {
        $this->record->refresh();
    }

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
