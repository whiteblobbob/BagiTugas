<?php

namespace App\Filament\Resources\MilestoneTasks\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\ViewEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class MilestoneTaskInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Task details')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        TextEntry::make('milestoneUser.role.name')
                            ->label('Role')
                            ->badge()
                            ->color('gray'),
                        TextEntry::make('milestoneUser.projectUser.user.name')
                            ->label('Assigned to'),
                        TextEntry::make('name'),
                        TextEntry::make('status')
                            ->badge()
                            ->color(fn (string $state): string => match ($state) {
                                'IN_PROGRESS' => 'warning',
                                'IN_REVIEW' => 'info',
                                'FINISHED' => 'success',
                                default => 'gray',
                            }),
                        TextEntry::make('created_at')
                            ->dateTime()
                            ->placeholder('-'),
                        TextEntry::make('updated_at')
                            ->dateTime()
                            ->placeholder('-'),
                    ]),
                ViewEntry::make('comments')
                    ->label(null)
                    ->view('filament.infolists.comment-thread', ['subjectType' => 'task'])
                    ->columnSpanFull(),
            ]);
    }
}
