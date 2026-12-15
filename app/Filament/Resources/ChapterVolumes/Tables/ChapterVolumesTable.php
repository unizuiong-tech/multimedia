<?php

namespace App\Filament\Resources\ChapterVolumes\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Columns\TextColumn;

class ChapterVolumesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')->label('分卷ID')->sortable(),
                TextColumn::make('work_id')->label('所属作品')->sortable(),
                TextColumn::make('title')->label('分卷/分季标题')->searchable()->sortable(),
                TextColumn::make('sort_order')->label('分卷排序')->sortable(),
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
