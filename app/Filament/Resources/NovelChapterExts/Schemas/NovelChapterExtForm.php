<?php

namespace App\Filament\Resources\NovelChapterExts\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;

class NovelChapterExtForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('chapter_id')->required()->numeric(),
                TextInput::make('word_count')->numeric()->default(0),
                TextInput::make('content_path')->default(''),
                Textarea::make('content_text')->columnSpanFull(),
            ]);
    }
}
