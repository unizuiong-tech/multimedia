<?php

namespace App\Filament\Resources\UserFavorites;

use App\Filament\Resources\UserFavorites\Pages\CreateUserFavorite;
use App\Filament\Resources\UserFavorites\Pages\EditUserFavorite;
use App\Filament\Resources\UserFavorites\Pages\ListUserFavorites;
use App\Filament\Resources\UserFavorites\Schemas\UserFavoriteForm;
use App\Filament\Resources\UserFavorites\Tables\UserFavoritesTable;
use App\Models\UserFavorite;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class UserFavoriteResource extends Resource
{
    protected static ?string $model = UserFavorite::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $navigationLabel = '用户收藏';
    protected static string|\UnitEnum|null $navigationGroup = '用户与订单';
    protected static ?string $modelLabel = '收藏';
    protected static ?string $pluralModelLabel = '用户收藏';
    protected static ?string $breadcrumb = '用户收藏';

    public static function form(Schema $schema): Schema
    {
        return UserFavoriteForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return UserFavoritesTable::configure($table);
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
            'index' => ListUserFavorites::route('/'),
            'create' => CreateUserFavorite::route('/create'),
            'edit' => EditUserFavorite::route('/{record}/edit'),
        ];
    }
}
