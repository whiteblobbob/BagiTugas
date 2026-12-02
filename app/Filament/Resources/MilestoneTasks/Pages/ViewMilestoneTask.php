<?php

namespace App\Filament\Resources\MilestoneTasks\Pages;

use App\Filament\Resources\MilestoneTasks\MilestoneTaskResource;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Gate;

class ViewMilestoneTask extends ViewRecord
{
    protected static string $resource = MilestoneTaskResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('requestReview')
                ->label('Request review')
                ->icon(Heroicon::OutlinedPaperAirplane)
                ->visible(fn (): bool => in_array($this->getRecord()->status, ['TODO', 'IN_PROGRESS'], true)
                    && Gate::allows('update', $this->getRecord()))
                ->action(fn () => $this->getRecord()->update(['status' => 'IN_REVIEW']))
                ->successNotificationTitle('Review requested'),
            Action::make('accept')
                ->label('Accept')
                ->icon(Heroicon::OutlinedCheckCircle)
                ->color('success')
                ->visible(fn (): bool => $this->getRecord()->status === 'IN_REVIEW'
                    && Gate::allows('review', $this->getRecord()))
                ->requiresConfirmation()
                ->action(fn () => $this->getRecord()->update(['status' => 'FINISHED']))
                ->successNotificationTitle('Task accepted'),
            Action::make('reject')
                ->label('Reject')
                ->icon(Heroicon::OutlinedXCircle)
                ->color('danger')
                ->visible(fn (): bool => $this->getRecord()->status === 'IN_REVIEW'
                    && Gate::allows('review', $this->getRecord()))
                ->requiresConfirmation()
                ->action(fn () => $this->getRecord()->update(['status' => 'IN_PROGRESS']))
                ->successNotificationTitle('Task rejected'),
            EditAction::make(),
        ];
    }
}
