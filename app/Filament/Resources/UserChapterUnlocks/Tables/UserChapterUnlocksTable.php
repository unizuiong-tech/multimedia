<?php

namespace App\Filament\Resources\UserChapterUnlocks\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;

class UserChapterUnlocksTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')->label('解锁记录ID')->sortable(),
                TextColumn::make('user_id')->label('用户')->sortable(),
                TextColumn::make('chapter_id')->label('章节/单视频')->sortable(),
                TextColumn::make('unlock_source')->label('解锁来源'),
                TextColumn::make('paid_amount')->label('实际消耗书币/金额')->sortable(),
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
