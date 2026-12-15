<?php

namespace App\Filament\Resources\FileCleanupQueues\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;

class FileCleanupQueuesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')->label('清理任务ID')->sortable(),
                TextColumn::make('file_path')->label('待清理文件路径')->searchable(),
                TextColumn::make('cleanup_status')->label('处理状态')->sortable(),
                TextColumn::make('delete_after_at')->label('允许执行物理删除时间')->dateTime()->sortable(),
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
