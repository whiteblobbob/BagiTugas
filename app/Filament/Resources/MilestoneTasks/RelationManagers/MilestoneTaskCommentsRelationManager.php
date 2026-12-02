<?php

namespace App\Filament\Resources\MilestoneTasks\RelationManagers;

use App\Models\MilestoneTaskComment;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Forms\Components\Textarea;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class MilestoneTaskCommentsRelationManager extends RelationManager
{
    protected static string $relationship = 'comments';

    protected static ?string $title = 'Comments';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Textarea::make('text')
                    ->required()
                    ->rows(3)
                    ->columnSpanFull(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('text')
            ->columns([
                TextColumn::make('user.name')
                    ->label('Author'),
                TextColumn::make('text')
                    ->wrap(),
                TextColumn::make('created_at')
                    ->label('Commented')
                    ->dateTime(),
            ])
            ->headerActions([
                CreateAction::make()
                    ->label('Add comment')
                    ->authorize(fn (): bool => auth()->user()->can('create', [MilestoneTaskComment::class, $this->getOwnerRecord()]))
                    ->mutateDataUsing(fn (array $data): array => [
                        ...$data,
                        'user_id' => auth()->id(),
                    ]),
            ])
            ->recordActions([
                DeleteAction::make(),
            ]);
    }
}
