<?php

namespace App\Filament\Resources\Projects\RelationManagers;

use App\Models\LinkProject;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Auth\Access\Response;
use Illuminate\Database\Eloquent\Model;

class LinksRelationManager extends RelationManager
{
    protected static string $relationship = 'links';

    protected static ?string $title = 'Links';

    public static function canViewForRecord(Model $ownerRecord, string $pageClass): bool
    {
        return auth()->user()?->can('view', $ownerRecord) ?? false;
    }

    public function getAuthorizationResponse(string $action, ?Model $record = null): Response
    {
        $user = auth()->user();

        if (! $user) {
            return Response::deny();
        }

        if (in_array($action, ['viewAny', 'view'], true)) {
            return $user->can('view', $this->getOwnerRecord())
                ? Response::allow()
                : Response::deny();
        }

        return $user->can('update', $this->getOwnerRecord())
            ? Response::allow()
            : Response::deny();
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('link')
                    ->required()
                    ->rules(['url:http,https'])
                    ->maxLength(2048),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('link')
            ->stackedOnMobile()
            ->columns([
                TextColumn::make('link')
                    ->label('Link')
                    ->weight('medium')
                    ->color('primary')
                    ->searchable()
                    ->limit(80)
                    ->copyable()
                    ->url(
                        fn (LinkProject $record): ?string => preg_match('#^https?://#i', $record->link) === 1
                            ? $record->link
                            : null,
                        shouldOpenInNewTab: true,
                    ),
            ])
            ->headerActions([
                CreateAction::make(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
