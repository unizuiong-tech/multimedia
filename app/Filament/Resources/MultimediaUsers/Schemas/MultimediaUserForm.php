<?php

namespace App\Filament\Resources\MultimediaUsers\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;

class MultimediaUserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nickname')->label('用户昵称')->default(''),
                TextInput::make('coin_balance')->label('书币/积分余额')->numeric()->default(0),
                TextInput::make('vip_expire_at')->label('VIP到期时间'),
                TextInput::make('account_status')->label('账号状态')->numeric()->default(1),
            ]);
    }
}
