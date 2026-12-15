<?php

namespace App\Filament\Resources\ComicChapterPages;

use App\Filament\Resources\ComicChapterPages\Pages\CreateComicChapterPage;
use App\Filament\Resources\ComicChapterPages\Pages\EditComicChapterPage;
use App\Filament\Resources\ComicChapterPages\Pages\ListComicChapterPages;
use App\Filament\Resources\ComicChapterPages\Schemas\ComicChapterPageForm;
use App\Filament\Resources\ComicChapterPages\Tables\ComicChapterPagesTable;
use App\Models\ComicChapterPage;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ComicChapterPageResource extends Resource
{
    protected static ?string $model = ComicChapterPage::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $navigationLabel = '漫画单页';
    protected static string|\UnitEnum|null $navigationGroup = '作品内容';
    protected static ?int $navigationSort = 6;
    protected static ?string $modelLabel = '漫画单页';
    protected static ?string $pluralModelLabel = '漫画单页';
    protected static ?string $breadcrumb = '漫画单页';

    public static function form(Schema $schema): Schema
    {
        return ComicChapterPageForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ComicChapterPagesTable::configure($table);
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
            'index' => ListComicChapterPages::route('/'),
            'create' => CreateComicChapterPage::route('/create'),
            'edit' => EditComicChapterPage::route('/{record}/edit'),
        ];
    }
}
