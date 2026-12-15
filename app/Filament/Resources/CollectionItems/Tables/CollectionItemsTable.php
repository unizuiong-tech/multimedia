<?php

namespace App\Filament\Resources\CollectionItems\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Columns\TextColumn;

class CollectionItemsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')->label('合集条目ID')->sortable(),
                TextColumn::make('collection_id')->label('合集')->sortable(),
                TextColumn::make('item_type')->label('条目类型'),
                TextColumn::make('work_id')->label('关联作品')->sortable(),
                TextColumn::make('sort_order')->label('合集内排序')->sortable(),
            ])
            ->filters([
                SelectFilter::make('item_type')
                    ->label('条目类型')
                    ->options([
                        'work' => '作品',
                        'chapter' => '章节',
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
