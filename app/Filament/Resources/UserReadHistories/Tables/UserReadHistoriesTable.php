<?php

namespace App\Filament\Resources\UserReadHistories\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;

class UserReadHistoriesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')->label('历史记录ID')->sortable(),
                TextColumn::make('user_id')->label('用户')->sortable(),
                TextColumn::make('work_id')->label('作品')->sortable(),
                TextColumn::make('chapter_id')->label('最后观看/阅读章节')->sortable(),
                TextColumn::make('progress_value')->label('进度值')->sortable(),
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
