<?php

namespace App\Filament\Resources\CollectionItems;

use App\Filament\Resources\CollectionItems\Pages\CreateCollectionItem;
use App\Filament\Resources\CollectionItems\Pages\EditCollectionItem;
use App\Filament\Resources\CollectionItems\Pages\ListCollectionItems;
use App\Filament\Resources\CollectionItems\Schemas\CollectionItemForm;
use App\Filament\Resources\CollectionItems\Tables\CollectionItemsTable;
use App\Models\CollectionItem;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class CollectionItemResource extends Resource
{
    protected static ?string $model = CollectionItem::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $navigationLabel = '合集明细';
    protected static string|\UnitEnum|null $navigationGroup = '合集管理';
    protected static ?string $modelLabel = '合集明细';
    protected static ?string $pluralModelLabel = '合集明细';
    protected static ?string $breadcrumb = '合集明细';

    public static function form(Schema $schema): Schema
    {
        return CollectionItemForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CollectionItemsTable::configure($table);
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
            'index' => ListCollectionItems::route('/'),
            'create' => CreateCollectionItem::route('/create'),
            'edit' => EditCollectionItem::route('/{record}/edit'),
        ];
    }
}
