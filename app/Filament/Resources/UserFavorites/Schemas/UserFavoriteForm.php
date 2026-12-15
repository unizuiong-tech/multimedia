<?php

namespace App\Filament\Resources\UserFavorites\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;

class UserFavoriteForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('user_id')->label('用户')->required()->numeric(),
                TextInput::make('work_id')->label('作品')->required()->numeric(),
                TextInput::make('content_type')->label('内容类型')->required(),
            ]);
    }
}
