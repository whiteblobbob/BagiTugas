<?php

namespace App\Filament\Resources\Projects\RelationManagers;

use App\Models\Role;
use Filament\Actions\AttachAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\DetachAction;
use Filament\Actions\DetachBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class UsersRelationManager extends RelationManager
{
    protected static string $relationship = 'workers';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                TextInput::make('system_role')
                    ->required()
                    ->datalist([
                        'TECH_SUPPORT',
                        'MANAGER',
                        'PROJECT_LEAD',
                        'USER',
                    ]),
                TextInput::make('email')
                    ->email()
                    ->required(),
                TextInput::make('password')
                    ->password()
                    ->required(fn (string $operation): bool => $operation === 'create')
                    ->dehydrated(fn (?string $state): bool => filled($state)),
                self::roleSelect(),
            ]);
    }

    public function infolist(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('name'),
                TextEntry::make('email'),
                TextEntry::make('pivot.role.name')
                    ->label('Project Role')
                    ->badge()
                    ->placeholder('-'),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('name')
            ->stackedOnMobile()
            ->columns([
                TextColumn::make('name')
                    ->weight('medium')
                    ->searchable(),
                TextColumn::make('email')
                    ->color('gray'),
                TextColumn::make('pivot.role.name')
                    ->label('Project Role')
                    ->badge()
                    ->color('gray')
                    ->placeholder('-'),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                CreateAction::make(),
                AttachAction::make()
                    ->preloadRecordSelect()
                    ->recordSelect(fn (Select $select): Select => $select->optionsLimit(5))
                    ->schema(fn (AttachAction $action): array => [
                        $action->getRecordSelect(),
                        self::roleSelect(),
                    ]),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
                DetachAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DetachBulkAction::make(),
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    protected static function roleSelect(): Select
    {
        return Select::make('role_id')
            ->label('Project Role')
            ->options(fn (): array => Role::query()
                ->orderBy('name')
                ->limit(5)
                ->pluck('name', 'id')
                ->all())
            ->getSearchResultsUsing(fn (string $search): array => Role::query()
                ->where('name', 'like', "%{$search}%")
                ->orderBy('name')
                ->limit(50)
                ->pluck('name', 'id')
                ->all())
            ->getOptionLabelUsing(fn (?string $value): ?string => Role::find($value)?->name)
            ->searchable()
            ->required();
    }
}
