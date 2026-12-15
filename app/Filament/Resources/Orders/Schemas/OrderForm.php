<?php

namespace App\Filament\Resources\Orders\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;

class OrderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('order_no')->label('业务订单号')->required(),
                TextInput::make('user_id')->label('用户')->required()->numeric(),
                TextInput::make('order_type')->label('订单类型')->required(),
                TextInput::make('target_id')->label('目标ID')->numeric()->default(0),
                TextInput::make('amount')->label('金额/书币数量')->numeric()->default(0),
                TextInput::make('pay_status')->label('支付状态')->numeric()->default(0),
            ]);
    }
}
