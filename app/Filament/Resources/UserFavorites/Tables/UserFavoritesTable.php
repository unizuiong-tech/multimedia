<?php

namespace App\Filament\Resources\UserFavorites\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;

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
                SelectFilter::make('content_type')
                    ->label('内容类型')
                    ->options([
                        'video' => '视频',
                        'comic' => '漫画',
                        'novel' => '小说',
                        'tv_series' => '电视剧',
                        'short_drama' => '短剧',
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
