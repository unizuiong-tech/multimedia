<?php

namespace App\Filament\Resources\VideoChapterExts\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;

class VideoChapterExtsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('chapter_id')->label('章节')->sortable(),
                TextColumn::make('duration_sec')->label('视频时长(秒)')->sortable(),
                TextColumn::make('transcode_status')->label('转码状态')->sortable(),
                TextColumn::make('m3u8_path')->label('当前m3u8路径')->searchable(),
            ])
            ->filters([
                SelectFilter::make('transcode_status')
                    ->label('转码状态')
                    ->options([
                        0 => '待处理',
                        1 => '转码中',
                        2 => '成功',
                        3 => '失败',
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
