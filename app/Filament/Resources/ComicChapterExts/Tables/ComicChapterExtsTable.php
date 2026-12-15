<?php

namespace App\Filament\Resources\ComicChapterExts\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Columns\TextColumn;

class ComicChapterExtsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('chapter_id')->label('章节')->sortable(),
                TextColumn::make('reading_mode')->label('阅读方向'),
                TextColumn::make('page_count')->label('本章总页数')->sortable(),
            ])
            ->filters([
                SelectFilter::make('reading_mode')
                    ->label('阅读方向')
                    ->options([
                        'vertical' => '条漫',
                        'ltr' => '从左到右',
                        'rtl' => '从右到左',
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
