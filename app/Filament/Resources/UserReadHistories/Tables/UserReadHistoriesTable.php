<?php

namespace App\Filament\Resources\UserReadHistories\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;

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
                SelectFilter::make('content_type')
                    ->label('内容类型')
                    ->options([
                        'video' => '视频',
                        'comic' => '漫画',
                        'novel' => '小说',
                        'tv_series' => '电视剧',
                        'short_drama' => '短剧',
                    ]),
                SelectFilter::make('progress_unit')
                    ->label('进度单位')
                    ->options([
                        'sec' => '秒',
                        'page' => '页',
                        'char' => '字符',
                        'pct' => '百分比',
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
