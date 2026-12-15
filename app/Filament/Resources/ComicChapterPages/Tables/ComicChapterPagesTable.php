<?php

namespace App\Filament\Resources\ComicChapterPages\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Columns\TextColumn;

class ComicChapterPagesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')->label('单页ID')->sortable(),
                TextColumn::make('chapter_id')->label('章节')->sortable(),
                TextColumn::make('page_no')->label('页码')->sortable(),
                TextColumn::make('mime_type')->label('图片MIME类型'),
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
