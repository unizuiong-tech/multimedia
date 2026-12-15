<?php

namespace App\Filament\Resources\ComicChapterExts\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;

class ComicChapterExtForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('chapter_id')->required()->numeric(),
                TextInput::make('reading_mode')->required()->default('vertical'),
                TextInput::make('page_count')->numeric()->default(0),
            ]);
    }
}
