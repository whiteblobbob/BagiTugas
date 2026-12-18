<?php

namespace App\Filament\Resources\Roles\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class RoleInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Role details')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        TextEntry::make('id')
                            ->label('ID')
                            ->size('sm'),
                        TextEntry::make('name'),
                    ]),
            ]);
    }
}
