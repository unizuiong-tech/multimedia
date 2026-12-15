<?php

namespace App\Filament\Resources\ChapterVolumes;

use App\Filament\Resources\ChapterVolumes\Pages\CreateChapterVolume;
use App\Filament\Resources\ChapterVolumes\Pages\EditChapterVolume;
use App\Filament\Resources\ChapterVolumes\Pages\ListChapterVolumes;
use App\Filament\Resources\ChapterVolumes\Schemas\ChapterVolumeForm;
use App\Filament\Resources\ChapterVolumes\Tables\ChapterVolumesTable;
use App\Models\ChapterVolume;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ChapterVolumeResource extends Resource
{
    protected static ?string $model = ChapterVolume::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $navigationLabel = '分季 / 分卷';
    protected static string|\UnitEnum|null $navigationGroup = '作品内容';
    protected static ?int $navigationSort = 2;
    protected static ?string $modelLabel = '分季 / 分卷';
    protected static ?string $pluralModelLabel = '分季 / 分卷';
    protected static ?string $breadcrumb = '分季 / 分卷';

    public static function form(Schema $schema): Schema
    {
        return ChapterVolumeForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ChapterVolumesTable::configure($table);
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
            'index' => ListChapterVolumes::route('/'),
            'create' => CreateChapterVolume::route('/create'),
            'edit' => EditChapterVolume::route('/{record}/edit'),
        ];
    }
}
