<?php

namespace App\Filament\Resources\WorkTags;

use App\Filament\Resources\WorkTags\Pages\CreateWorkTags;
use App\Filament\Resources\WorkTags\Pages\EditWorkTags;
use App\Filament\Resources\WorkTags\Pages\ListWorkTags;
use App\Filament\Resources\WorkTags\Schemas\WorkTagsForm;
use App\Filament\Resources\WorkTags\Tables\WorkTagsTable;
use App\Models\WorkTags;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class WorkTagsResource extends Resource
{
    protected static ?string $model = WorkTags::class;

    // protected static bool $shouldRegisterNavigation = false;
    protected static ?string $navigationLabel = '作品标签关联';
    protected static string|\UnitEnum|null $navigationGroup = '标签管理';
    protected static ?int $navigationSort = 3;
    protected static ?string $modelLabel = '作品标签';
    protected static ?string $pluralModelLabel = '作品标签关联';
    protected static ?string $breadcrumb = '作品标签关联';

    protected static ?string $recordTitleAttribute = 'yes';

    public static function form(Schema $schema): Schema
    {
        return WorkTagsForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return WorkTagsTable::configure($table);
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
            'index' => ListWorkTags::route('/'),
            'create' => CreateWorkTags::route('/create'),
            'edit' => EditWorkTags::route('/{record}/edit'),
        ];
    }
}
