<?php

namespace App\Filament\Resources\Projects\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ProjectInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Project details')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        TextEntry::make('client_name')
                            ->label('Client name'),
                        TextEntry::make('lead.name')
                            ->label('Project Lead')
                            ->placeholder('-'),
                        TextEntry::make('budget'),
                        TextEntry::make('status')
                            ->badge()
                            ->color(fn (string $state): string => match ($state) {
                                'IN_PROGRESS' => 'warning',
                                'FINISHED' => 'success',
                                default => 'gray',
                            }),
                        TextEntry::make('deadline')
                            ->dateTime(),
                        TextEntry::make('created_at')
                            ->dateTime()
                            ->placeholder('-'),
                        TextEntry::make('description')
                            ->placeholder('-')
                            ->columnSpanFull(),
                        TextEntry::make('updated_at')
                            ->dateTime()
                            ->placeholder('-'),
                    ]),
            ]);
    }
}
