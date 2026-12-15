<?php

namespace App\Filament\Resources\MultimediaUsers\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;

class MultimediaUsersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')->label('用户ID')->sortable(),
                TextColumn::make('nickname')->label('用户昵称')->searchable()->sortable(),
                TextColumn::make('coin_balance')->label('书币/积分余额')->sortable(),
                TextColumn::make('account_status')->label('账号状态')->sortable(),
            ])
            ->filters([
                SelectFilter::make('account_status')
                    ->label('账号状态')
                    ->options([
                        1 => '正常',
                        2 => '封禁',
                    ]),
                TrashedFilter::make()->label('删除状态'),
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
