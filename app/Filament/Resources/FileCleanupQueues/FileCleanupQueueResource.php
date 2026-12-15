<?php

namespace App\Filament\Resources\FileCleanupQueues;

use App\Filament\Resources\FileCleanupQueues\Pages\CreateFileCleanupQueue;
use App\Filament\Resources\FileCleanupQueues\Pages\EditFileCleanupQueue;
use App\Filament\Resources\FileCleanupQueues\Pages\ListFileCleanupQueues;
use App\Filament\Resources\FileCleanupQueues\Schemas\FileCleanupQueueForm;
use App\Filament\Resources\FileCleanupQueues\Tables\FileCleanupQueuesTable;
use App\Models\FileCleanupQueue;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class FileCleanupQueueResource extends Resource
{
    protected static ?string $model = FileCleanupQueue::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $navigationLabel = '待清理文件';
    protected static string|\UnitEnum|null $navigationGroup = '系统管理';
    protected static ?string $modelLabel = '待清理文件';
    protected static ?string $pluralModelLabel = '待清理文件';
    protected static ?string $breadcrumb = '待清理文件';

    public static function form(Schema $schema): Schema
    {
        return FileCleanupQueueForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return FileCleanupQueuesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListFileCleanupQueues::route('/'),
            'create' => CreateFileCleanupQueue::route('/create'),
            'edit' => EditFileCleanupQueue::route('/{record}/edit'),
        ];
    }
}
