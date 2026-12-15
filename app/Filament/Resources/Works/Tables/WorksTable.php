<?php

namespace App\Filament\Resources\Works\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;

class WorksTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')->label('作品ID')->sortable(),
                TextColumn::make('title')->label('作品标题')->searchable()->sortable(),
                TextColumn::make('content_type')->label('内容类型')->searchable(),
                TextColumn::make('publish_status')->label('发布状态')->sortable(),
                TextColumn::make('chapter_count')->label('已发布章节/分集总数')->sortable(),
                TextColumn::make('updated_at')->label('更新时间')->dateTime()->sortable(),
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
                SelectFilter::make('publish_status')
                    ->label('发布状态')
                    ->options([
                        0 => '草稿',
                        1 => '连载中',
                        2 => '已完结',
                        3 => '已下架',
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
