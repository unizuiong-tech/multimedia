<?php

namespace App\Filament\Resources\UserChapterUnlocks\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;

class UserChapterUnlockForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('user_id')->required()->numeric(),
                TextInput::make('work_id')->required()->numeric(),
                TextInput::make('chapter_id')->required()->numeric(),
                TextInput::make('content_type')->required(),
                TextInput::make('unlock_source')->default('coin'),
                TextInput::make('paid_amount')->numeric()->default(0),
                TextInput::make('order_no')->default(''),
            ]);
    }
}
