<?php

namespace App\Filament\Resources\MilestoneTasks;

use App\Filament\Resources\MilestoneTasks\Pages\CreateMilestoneTask;
use App\Filament\Resources\MilestoneTasks\Pages\EditMilestoneTask;
use App\Filament\Resources\MilestoneTasks\Pages\ListMilestoneTasks;
use App\Filament\Resources\MilestoneTasks\Pages\ViewMilestoneTask;
use App\Filament\Resources\MilestoneTasks\RelationManagers\MilestoneTaskCommentsRelationManager;
use App\Filament\Resources\MilestoneTasks\Schemas\MilestoneTaskForm;
use App\Filament\Resources\MilestoneTasks\Schemas\MilestoneTaskInfolist;
use App\Filament\Resources\MilestoneTasks\Tables\MilestoneTasksTable;
use App\Models\MilestoneTask;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class MilestoneTaskResource extends Resource
{
    protected static ?string $model = MilestoneTask::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return MilestoneTaskForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return MilestoneTaskInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return MilestoneTasksTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            MilestoneTaskCommentsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListMilestoneTasks::route('/'),
            'create' => CreateMilestoneTask::route('/create'),
            'view' => ViewMilestoneTask::route('/{record}'),
            'edit' => EditMilestoneTask::route('/{record}/edit'),
        ];
    }
}
