<?php

namespace App\Filament\Resources\FileCleanupQueues\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;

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
                SelectFilter::make('cleanup_status')
                    ->label('处理状态')
                    ->options([
                        0 => '待清理',
                        1 => '已物理删除',
                        2 => '清理失败',
                        3 => '已跳过/恢复取消',
                    ]),
                SelectFilter::make('cleanup_reason')
                    ->label('入队原因')
                    ->options([
                        'replaced' => '替换新文件',
                        'soft_deleted' => '资源逻辑删除',
                    ]),
                SelectFilter::make('file_kind')
                    ->label('清理类型')
                    ->options([
                        'file' => '单文件',
                        'dir' => '目录',
                    ]),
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
