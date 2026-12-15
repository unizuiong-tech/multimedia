<?php

namespace App\Filament\Resources\TagAliases;

use App\Filament\Resources\TagAliases\Pages\CreateTagAlias;
use App\Filament\Resources\TagAliases\Pages\EditTagAlias;
use App\Filament\Resources\TagAliases\Pages\ListTagAliases;
use App\Filament\Resources\TagAliases\Schemas\TagAliasForm;
use App\Filament\Resources\TagAliases\Tables\TagAliasesTable;
use App\Models\TagAlias;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class TagAliasResource extends Resource
{
    protected static ?string $model = TagAlias::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $navigationLabel = '标签同义词映射';
    protected static string|\UnitEnum|null $navigationGroup = '标签管理';
    protected static ?string $modelLabel = '标签同义词';
    protected static ?string $pluralModelLabel = '标签同义词映射';
    protected static ?string $breadcrumb = '标签同义词映射';

    protected static ?string $recordTitleAttribute = '标签别名';

    public static function form(Schema $schema): Schema
    {
        return TagAliasForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TagAliasesTable::configure($table);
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
            'index' => ListTagAliases::route('/'),
            'create' => CreateTagAlias::route('/create'),
            'edit' => EditTagAlias::route('/{record}/edit'),
        ];
    }
}
