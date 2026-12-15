<?php

namespace App\Filament\Resources\UserChapterUnlocks\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;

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
                SelectFilter::make('content_type')
                    ->label('内容类型')
                    ->options([
                        'video' => '视频',
                        'comic' => '漫画',
                        'novel' => '小说',
                        'tv_series' => '电视剧',
                        'short_drama' => '短剧',
                    ]),
                SelectFilter::make('unlock_source')
                    ->label('解锁来源')
                    ->options([
                        'coin' => '书币购买',
                        'vip' => '会员',
                        'gift' => '赠送',
                        'promo' => '活动',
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
