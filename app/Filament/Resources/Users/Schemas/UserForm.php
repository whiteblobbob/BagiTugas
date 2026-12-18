<?php

namespace App\Filament\Resources\Users\Schemas;

use App\Models\Project;
use App\Models\Role;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('User details')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('name')
                            ->required(),
                        TextInput::make('system_role')
                            ->nullable()
                            ->datalist([
                                'TECH_SUPPORT',
                                'MANAGER',
                                'PROJECT_LEAD',
                                'USER',
                            ])
                            ->helperText('TECH_SUPPORT, MANAGER, PROJECT_LEAD, USER'),
                        TextInput::make('email')
                            ->email()
                            ->required(),
                        TextInput::make('password')
                            ->password()
                            ->required(fn (string $operation): bool => $operation === 'create')
                            ->dehydrated(fn (?string $state): bool => filled($state))
                            ->helperText(fn (string $operation): ?string => $operation === 'edit' ? 'Leave blank to keep the current password.' : null),
                        Select::make('projects')
                            ->multiple()
                            ->relationship(titleAttribute: 'name')
                            ->options(fn (): array => Project::query()
                                ->orderBy('name')
                                ->limit(5)
                                ->pluck('name', 'id')
                                ->all())
                            ->searchable()
                            ->preload(),
                        Select::make('roles')
                            ->label('Roles')
                            ->multiple()
                            ->relationship('roles', 'name')
                            ->options(fn (): array => Role::query()
                                ->orderBy('name')
                                ->limit(5)
                                ->pluck('name', 'id')
                                ->all())
                            ->searchable()
                            ->preload(),
                    ]),
            ]);
    }
}
