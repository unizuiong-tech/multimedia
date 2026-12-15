<?php

namespace App\Filament\Resources\ComicChapterPages\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;

class ComicChapterPageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('chapter_id')->required()->numeric(),
                TextInput::make('page_no')->required()->numeric(),
                TextInput::make('image_path')->required(),
                TextInput::make('mime_type')->default('image/webp'),
                TextInput::make('width')->numeric()->default(0),
                TextInput::make('height')->numeric()->default(0),
                TextInput::make('file_size_bytes')->numeric()->default(0),
            ]);
    }
}
