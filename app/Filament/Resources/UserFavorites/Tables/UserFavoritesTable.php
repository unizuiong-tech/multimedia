<?php

namespace App\Filament\Resources\UserFavorites\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;

class UserFavoritesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')->label('收藏ID')->sortable(),
                TextColumn::make('user_id')->label('用户')->sortable(),
                TextColumn::make('work_id')->label('作品')->sortable(),
                TextColumn::make('content_type')->label('内容类型'),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
