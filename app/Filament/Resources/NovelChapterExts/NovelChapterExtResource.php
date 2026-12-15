<?php

namespace App\Filament\Resources\NovelChapterExts;

use App\Filament\Resources\NovelChapterExts\Pages\CreateNovelChapterExt;
use App\Filament\Resources\NovelChapterExts\Pages\EditNovelChapterExt;
use App\Filament\Resources\NovelChapterExts\Pages\ListNovelChapterExts;
use App\Filament\Resources\NovelChapterExts\Schemas\NovelChapterExtForm;
use App\Filament\Resources\NovelChapterExts\Tables\NovelChapterExtsTable;
use App\Models\NovelChapterExt;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class NovelChapterExtResource extends Resource
{
    protected static ?string $model = NovelChapterExt::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $navigationLabel = '小说章节';
    protected static string|\UnitEnum|null $navigationGroup = '作品内容';
    protected static ?int $navigationSort = 7;
    protected static ?string $modelLabel = '小说章节';
    protected static ?string $pluralModelLabel = '小说章节';
    protected static ?string $breadcrumb = '小说章节';

    public static function form(Schema $schema): Schema
    {
        return NovelChapterExtForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return NovelChapterExtsTable::configure($table);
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
            'index' => ListNovelChapterExts::route('/'),
            'create' => CreateNovelChapterExt::route('/create'),
            'edit' => EditNovelChapterExt::route('/{record}/edit'),
        ];
    }
}
