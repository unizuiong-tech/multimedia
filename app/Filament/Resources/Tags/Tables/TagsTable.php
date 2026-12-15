<?php

namespace App\Filament\Resources\Tags\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class TagsTable
{
    public static function configure(Table $table): Table
    {
        return $table
        ->defaultSort('sort_order', 'asc')
        ->reorderable('sort_order') // 开启拖拽排序并自动更新 sort_order
        ->columns([
            TextColumn::make('id')
                ->label('ID')
                ->searchable()
                ->sortable(),
                
            TextColumn::make('group_code')
                ->label('分组编码')
                ->badge()
                ->searchable()
                ->sortable()
                ->copyable(),

            TextColumn::make('name')
                ->label('名称')
                ->searchable()
                ->sortable(),

            TextColumn::make('sort_order')
                ->label('排序')
                ->numeric()
                ->sortable(),

            TextColumn::make('created_at')
                ->label('创建时间')
                ->dateTime('Y-m-d H:i')
                ->sortable()
                ->toggleable(isToggledHiddenByDefault: true),

            TextColumn::make('updated_at')
                ->label('更新时间')
                ->dateTime('Y-m-d H:i')
                ->sortable()
                ->toggleable(isToggledHiddenByDefault: true),

            TextColumn::make('deleted_at')
                ->label('删除时间')
                ->dateTime('Y-m-d H:i')
                ->sortable()
                ->toggleable(isToggledHiddenByDefault: true),
        ])
        ->filters([
            SelectFilter::make('group_code')
                ->label('标签分组')
                ->options([
                    'general' => '通用',
                    'genre' => '题材',
                    'mood' => '看点',
                    'region' => '地区',
                ]),
            TrashedFilter::make()->label('删除状态'),
        ])
        ->recordActions([
            EditAction::make(),
            DeleteAction::make()->label('删除'),
            RestoreAction::make(),
            ForceDeleteAction::make(),
        ])
        ->toolbarActions([
            RestoreBulkAction::make(),
            BulkActionGroup::make([
                DeleteBulkAction::make(),
                RestoreBulkAction::make(),
                ForceDeleteBulkAction::make(),
            ]),
        ]);
    }
}
