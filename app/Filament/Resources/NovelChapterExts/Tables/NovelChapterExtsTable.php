<?php

namespace App\Filament\Resources\NovelChapterExts\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Columns\TextColumn;

class NovelChapterExtsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('chapter_id')->label('章节')->sortable(),
                TextColumn::make('word_count')->label('本章字数')->sortable(),
                TextColumn::make('content_path')->label('当前正文文件路径')->searchable(),
            ])
            ->filters([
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
