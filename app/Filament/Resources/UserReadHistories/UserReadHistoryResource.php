<?php

namespace App\Filament\Resources\UserReadHistories;

use App\Filament\Resources\UserReadHistories\Pages\CreateUserReadHistory;
use App\Filament\Resources\UserReadHistories\Pages\EditUserReadHistory;
use App\Filament\Resources\UserReadHistories\Pages\ListUserReadHistories;
use App\Filament\Resources\UserReadHistories\Schemas\UserReadHistoryForm;
use App\Filament\Resources\UserReadHistories\Tables\UserReadHistoriesTable;
use App\Models\UserReadHistory;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class UserReadHistoryResource extends Resource
{
    protected static ?string $model = UserReadHistory::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $navigationLabel = '用户浏览阅读进度';
    protected static string|\UnitEnum|null $navigationGroup = '用户与订单';
    protected static ?string $modelLabel = '浏览阅读进度';
    protected static ?string $pluralModelLabel = '用户浏览阅读进度';
    protected static ?string $breadcrumb = '用户浏览阅读进度';

    public static function form(Schema $schema): Schema
    {
        return UserReadHistoryForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return UserReadHistoriesTable::configure($table);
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
            'index' => ListUserReadHistories::route('/'),
            'create' => CreateUserReadHistory::route('/create'),
            'edit' => EditUserReadHistory::route('/{record}/edit'),
        ];
    }
}
