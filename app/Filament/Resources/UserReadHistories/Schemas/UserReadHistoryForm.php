<?php

namespace App\Filament\Resources\UserReadHistories\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;

class UserReadHistoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('user_id')->required()->numeric(),
                TextInput::make('work_id')->required()->numeric(),
                TextInput::make('chapter_id')->required()->numeric(),
                TextInput::make('chapter_title')->default(''),
                TextInput::make('content_type')->required(),
                TextInput::make('progress_value')->numeric()->default(0),
                TextInput::make('progress_unit')->default('sec'),
            ]);
    }
}
