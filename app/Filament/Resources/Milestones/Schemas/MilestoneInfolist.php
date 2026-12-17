<?php

namespace App\Filament\Resources\Milestones\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\ViewEntry;
use Filament\Schemas\Schema;

class MilestoneInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('id')
                    ->label('ID'),
                TextEntry::make('project.name')
                    ->label('Project'),
                TextEntry::make('name'),
                IconEntry::make('is_finished')
                    ->boolean(),
                ViewEntry::make('comments')
                    ->label(null)
                    ->view('filament.infolists.comment-thread', ['subjectType' => 'milestone'])
                    ->columnSpanFull(),
            ]);
    }
}
