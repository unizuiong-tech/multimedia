<?php

namespace App\Filament\Resources\Chapters\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;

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
