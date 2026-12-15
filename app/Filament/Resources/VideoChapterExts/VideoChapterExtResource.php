<?php

namespace App\Filament\Resources\VideoChapterExts;

use App\Filament\Resources\VideoChapterExts\Pages\CreateVideoChapterExt;
use App\Filament\Resources\VideoChapterExts\Pages\EditVideoChapterExt;
use App\Filament\Resources\VideoChapterExts\Pages\ListVideoChapterExts;
use App\Filament\Resources\VideoChapterExts\Schemas\VideoChapterExtForm;
use App\Filament\Resources\VideoChapterExts\Tables\VideoChapterExtsTable;
use App\Models\VideoChapterExt;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class VideoChapterExtResource extends Resource
{
    protected static ?string $model = VideoChapterExt::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $navigationLabel = '视频分集';
    protected static string|\UnitEnum|null $navigationGroup = '作品内容';
    protected static ?int $navigationSort = 4;
    protected static ?string $modelLabel = '视频分集';
    protected static ?string $pluralModelLabel = '视频分集';
    protected static ?string $breadcrumb = '视频分集';

    public static function form(Schema $schema): Schema
    {
        return VideoChapterExtForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return VideoChapterExtsTable::configure($table);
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
            'index' => ListVideoChapterExts::route('/'),
            'create' => CreateVideoChapterExt::route('/create'),
            'edit' => EditVideoChapterExt::route('/{record}/edit'),
        ];
    }
}
