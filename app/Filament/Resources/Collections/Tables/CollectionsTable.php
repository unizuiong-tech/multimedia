<?php

namespace App\Filament\Resources\Collections\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;

class CollectionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')->label('合集ID')->sortable(),
                TextColumn::make('title')->label('合集标题')->searchable()->sortable(),
                TextColumn::make('content_type')->label('合集类型'),
                TextColumn::make('publish_status')->label('状态')->sortable(),
            ])
            ->filters([
                SelectFilter::make('content_type')
                    ->label('合集类型')
                    ->options([
                        'video' => '视频',
                        'comic' => '漫画',
                        'novel' => '小说',
                        'tv_series' => '电视剧',
                        'short_drama' => '短剧',
                        'mixed' => '混合',
                    ]),
                SelectFilter::make('publish_status')
                    ->label('状态')
                    ->options([
                        0 => '草稿',
                        1 => '上架',
                        2 => '下架',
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
