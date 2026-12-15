<?php

namespace App\Filament\Resources\Chapters\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;

class ChapterForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('admin_id')->numeric()->default(0),
                TextInput::make('work_id')->required()->numeric(),
                TextInput::make('volume_id')->numeric(),
                TextInput::make('sort_order')->numeric()->default(0),
                TextInput::make('title')->required(),
                TextInput::make('access_type')->numeric()->default(0),
                TextInput::make('default_price')->numeric()->default(0),
                TextInput::make('chapter_status')->numeric()->default(0),
            ]);
    }
}
