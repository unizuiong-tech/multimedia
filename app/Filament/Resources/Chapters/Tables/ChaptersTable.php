<?php

namespace App\Filament\Resources\Chapters\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;

class ChaptersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')->label('章节ID')->sortable(),
                TextColumn::make('work_id')->label('所属作品')->sortable(),
                TextColumn::make('title')->label('章节/分集标题')->searchable()->sortable(),
                TextColumn::make('chapter_status')->label('章节状态')->sortable(),
                TextColumn::make('sort_order')->label('排序号')->sortable(),
            ])
            ->filters([
                SelectFilter::make('chapter_status')
                    ->label('章节状态')
                    ->options([
                        0 => '处理中/草稿',
                        1 => '已发布',
                        2 => '已下架',
                    ]),
                SelectFilter::make('access_type')
                    ->label('访问权限')
                    ->options([
                        0 => '免费',
                        1 => '单章付费',
                        2 => 'VIP专属',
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
