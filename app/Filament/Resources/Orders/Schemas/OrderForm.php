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
                TextInput::make('order_no')->required(),
                TextInput::make('user_id')->required()->numeric(),
                TextInput::make('order_type')->required(),
                TextInput::make('target_id')->numeric()->default(0),
                TextInput::make('amount')->numeric()->default(0),
                TextInput::make('pay_status')->numeric()->default(0),
            ]);
    }
}
