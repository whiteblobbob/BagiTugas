<?php

namespace App\Filament\Resources\Projects\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ProjectForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                TextInput::make('client_name')
                    ->required(),
                TextInput::make('budget')
                    ->required()
                    ->numeric()
                    ->inputMode('decimal'),
                TextInput::make('status')
                    ->required()
                    ->default('planning'),
                DateTimePicker::make('deadline')
                    ->required(),
            ]);
    }
}
