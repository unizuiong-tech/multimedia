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
                TextInput::make('chapter_id')->label('章节')->required()->numeric(),
                TextInput::make('reading_mode')->label('阅读方向')->required()->default('vertical'),
                TextInput::make('page_count')->label('本章总页数')->numeric()->default(0),
            ]);
    }
}
