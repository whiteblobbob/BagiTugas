<?php

namespace App\Filament\Resources\Milestones\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class MilestonesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->stackedOnMobile()
            ->columns([
                TextColumn::make('id')
                    ->label('ID')
                    ->searchable()
                    ->limit(14)
                    ->tooltip(fn ($record): string => $record->id)
                    ->color('gray')
                    ->size('sm'),
                TextColumn::make('project.name')
                    ->color('gray')
                    ->searchable(),
                TextColumn::make('name')
                    ->weight('medium')
                    ->searchable(),
                IconColumn::make('is_finished')
                    ->label('Finished')
                    ->boolean(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
