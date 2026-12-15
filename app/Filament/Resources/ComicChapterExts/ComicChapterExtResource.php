<?php

namespace App\Filament\Resources\ComicChapterExts;

use App\Filament\Resources\ComicChapterExts\Pages\CreateComicChapterExt;
use App\Filament\Resources\ComicChapterExts\Pages\EditComicChapterExt;
use App\Filament\Resources\ComicChapterExts\Pages\ListComicChapterExts;
use App\Filament\Resources\ComicChapterExts\Schemas\ComicChapterExtForm;
use App\Filament\Resources\ComicChapterExts\Tables\ComicChapterExtsTable;
use App\Models\ComicChapterExt;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ComicChapterExtResource extends Resource
{
    protected static ?string $model = ComicChapterExt::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $navigationLabel = '漫画章节';
    protected static string|\UnitEnum|null $navigationGroup = '作品内容';
    protected static ?int $navigationSort = 5;
    protected static ?string $modelLabel = '漫画章节';
    protected static ?string $pluralModelLabel = '漫画章节';
    protected static ?string $breadcrumb = '漫画章节';

    public static function form(Schema $schema): Schema
    {
        return ComicChapterExtForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ComicChapterExtsTable::configure($table);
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
            'index' => ListComicChapterExts::route('/'),
            'create' => CreateComicChapterExt::route('/create'),
            'edit' => EditComicChapterExt::route('/{record}/edit'),
        ];
    }
}
