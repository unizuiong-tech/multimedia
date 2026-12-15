<?php

namespace App\Filament\Resources\UserChapterUnlocks;

use App\Filament\Resources\UserChapterUnlocks\Pages\CreateUserChapterUnlock;
use App\Filament\Resources\UserChapterUnlocks\Pages\EditUserChapterUnlock;
use App\Filament\Resources\UserChapterUnlocks\Pages\ListUserChapterUnlocks;
use App\Filament\Resources\UserChapterUnlocks\Schemas\UserChapterUnlockForm;
use App\Filament\Resources\UserChapterUnlocks\Tables\UserChapterUnlocksTable;
use App\Models\UserChapterUnlock;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class UserChapterUnlockResource extends Resource
{
    protected static ?string $model = UserChapterUnlock::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $navigationLabel = '用户章节解锁';
    protected static string|\UnitEnum|null $navigationGroup = '用户与订单';
    protected static ?string $modelLabel = '章节解锁记录';
    protected static ?string $pluralModelLabel = '用户章节解锁';
    protected static ?string $breadcrumb = '用户章节解锁';

    public static function form(Schema $schema): Schema
    {
        return UserChapterUnlockForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return UserChapterUnlocksTable::configure($table);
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
            'index' => ListUserChapterUnlocks::route('/'),
            'create' => CreateUserChapterUnlock::route('/create'),
            'edit' => EditUserChapterUnlock::route('/{record}/edit'),
        ];
    }
}
