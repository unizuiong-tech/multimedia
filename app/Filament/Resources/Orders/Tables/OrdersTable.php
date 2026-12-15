<?php

namespace App\Filament\Resources\Orders\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;

class OrdersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')->label('订单ID')->sortable(),
                TextColumn::make('order_no')->label('业务订单号')->searchable()->sortable(),
                TextColumn::make('user_id')->label('用户')->sortable(),
                TextColumn::make('order_type')->label('订单类型'),
                TextColumn::make('amount')->label('金额/书币数量')->sortable(),
                TextColumn::make('pay_status')->label('支付状态')->sortable(),
            ])
            ->filters([
                SelectFilter::make('order_type')
                    ->label('订单类型')
                    ->options([
                        'recharge' => '充值',
                        'unlock_chapter' => '单章解锁',
                        'vip' => '会员',
                    ]),
                SelectFilter::make('pay_status')
                    ->label('支付状态')
                    ->options([
                        0 => '待支付',
                        1 => '已支付',
                        2 => '已取消',
                        3 => '已退款',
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
