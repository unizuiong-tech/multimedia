<?php

namespace App\Filament\Resources\Works\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;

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
