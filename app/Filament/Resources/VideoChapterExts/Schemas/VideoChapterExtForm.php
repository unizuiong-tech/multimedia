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
                TextInput::make('chapter_id')->label('章节')->required()->numeric(),
                TextInput::make('m3u8_path')->label('当前m3u8路径')->default(''),
                TextInput::make('poster_path')->label('当前视频封面路径')->default(''),
                TextInput::make('duration_sec')->label('视频时长(秒)')->numeric()->default(0),
                TextInput::make('transcode_status')->label('转码状态')->numeric()->default(0),
            ]);
    }
}
