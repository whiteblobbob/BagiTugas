<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class UserInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('User details')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        TextEntry::make('system_role')
                            ->badge()
                            ->color('gray')
                            ->placeholder('-'),
                        TextEntry::make('roles.name')
                            ->label('Roles')
                            ->badge()
                            ->color('gray')
                            ->placeholder('-'),
                        TextEntry::make('projects.name')
                            ->label('Projects')
                            ->placeholder('-')
                            ->columnSpanFull(),
                        TextEntry::make('created_at')
                            ->dateTime()
                            ->placeholder('-'),
                        TextEntry::make('updated_at')
                            ->dateTime()
                            ->placeholder('-'),
                    ]),
            ]);
    }
}
