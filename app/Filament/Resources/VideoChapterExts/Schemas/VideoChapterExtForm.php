<?php

namespace App\Filament\Resources\VideoChapterExts\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;

class VideoChapterExtForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('chapter_id')->required()->numeric(),
                TextInput::make('m3u8_path')->default(''),
                TextInput::make('poster_path')->default(''),
                TextInput::make('duration_sec')->numeric()->default(0),
                TextInput::make('transcode_status')->numeric()->default(0),
            ]);
    }
}
