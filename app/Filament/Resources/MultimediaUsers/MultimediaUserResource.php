<?php

namespace App\Filament\Resources\MultimediaUsers;

use App\Filament\Resources\MultimediaUsers\Pages\CreateMultimediaUser;
use App\Filament\Resources\MultimediaUsers\Pages\EditMultimediaUser;
use App\Filament\Resources\MultimediaUsers\Pages\ListMultimediaUsers;
use App\Filament\Resources\MultimediaUsers\Schemas\MultimediaUserForm;
use App\Filament\Resources\MultimediaUsers\Tables\MultimediaUsersTable;
use App\Models\MultimediaUser;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class MultimediaUserResource extends Resource
{
    protected static ?string $model = MultimediaUser::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $navigationLabel = '用户';
    protected static string|\UnitEnum|null $navigationGroup = '用户与订单';
    protected static ?string $modelLabel = '用户';
    protected static ?string $pluralModelLabel = '用户';
    protected static ?string $breadcrumb = '用户';

    public static function form(Schema $schema): Schema
    {
        return MultimediaUserForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return MultimediaUsersTable::configure($table);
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
            'index' => ListMultimediaUsers::route('/'),
            'create' => CreateMultimediaUser::route('/create'),
            'edit' => EditMultimediaUser::route('/{record}/edit'),
        ];
    }
}
