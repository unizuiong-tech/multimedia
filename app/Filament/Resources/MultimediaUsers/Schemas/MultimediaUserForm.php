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
                TextInput::make('nickname')->default(''),
                TextInput::make('coin_balance')->numeric()->default(0),
                TextInput::make('vip_expire_at'),
                TextInput::make('account_status')->numeric()->default(1),
            ]);
    }
}
