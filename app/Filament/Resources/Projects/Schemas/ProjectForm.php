<?php

namespace App\Filament\Resources\Projects\Schemas;

use App\Models\User;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Validation\Rules\Exists;

class ProjectForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Project details')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('name')
                            ->required(),
                        TextInput::make('client_name')
                            ->required(),
                        TextInput::make('budget')
                            ->required()
                            ->numeric()
                            ->inputMode('decimal'),
                        Select::make('project_lead_id')
                            ->relationship(
                                'lead',
                                'name',
                                modifyQueryUsing: fn (Builder $query) => $query->where('system_role', 'PROJECT_LEAD'),
                            )
                            ->options(fn (): array => User::query()
                                ->where('system_role', 'PROJECT_LEAD')
                                ->orderBy('name')
                                ->limit(5)
                                ->pluck('name', 'id')
                                ->all())
                            ->searchable()
                            ->preload()
                            ->exists(
                                table: 'users',
                                column: 'id',
                                modifyRuleUsing: fn (Exists $rule) => $rule->where('system_role', 'PROJECT_LEAD'),
                            )
                            ->nullable(),
                        Select::make('status')
                            ->options([
                                'PLANNING' => 'PLANNING',
                                'IN_PROGRESS' => 'IN_PROGRESS',
                                'FINISHED' => 'FINISHED',
                            ])
                            ->default('PLANNING')
                            ->disabledOn('create')
                            ->required(),
                        DateTimePicker::make('deadline')
                            ->required()
                            ->minDate(today()),
                        Textarea::make('description')
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
