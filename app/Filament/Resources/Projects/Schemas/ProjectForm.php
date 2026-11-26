<?php

namespace App\Filament\Resources\Projects\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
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
                Select::make('project_lead_id')
                    ->relationship('lead', 'name')
                    ->searchable()
                    ->nullable(),
                Select::make('status')
                    ->options([
                        'PLANNING' => 'PLANNING',
                        'IN_PROGRESS' => 'IN_PROGRESS',
                        'FINISHED' => 'FINISHED',
                    ])
                    ->default('PLANNING')
                    ->required(),
                Textarea::make('description'),
                DateTimePicker::make('deadline')
                    ->required(),
            ]);
    }
}
