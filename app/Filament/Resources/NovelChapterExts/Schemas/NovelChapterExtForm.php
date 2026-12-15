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
                TextInput::make('chapter_id')->label('章节')->required()->numeric(),
                TextInput::make('word_count')->label('本章字数')->numeric()->default(0),
                TextInput::make('content_path')->label('当前正文文件路径')->default(''),
                Textarea::make('content_text')->label('正文内容')->columnSpanFull(),
            ]);
    }
}
