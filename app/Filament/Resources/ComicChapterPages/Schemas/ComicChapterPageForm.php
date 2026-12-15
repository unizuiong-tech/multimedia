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
                TextInput::make('chapter_id')->label('章节')->required()->numeric(),
                TextInput::make('page_no')->label('页码')->required()->numeric(),
                TextInput::make('image_path')->label('当前单页图片路径')->required(),
                TextInput::make('mime_type')->label('图片MIME类型')->default('image/webp'),
                TextInput::make('width')->label('图片宽度(px)')->numeric()->default(0),
                TextInput::make('height')->label('图片高度(px)')->numeric()->default(0),
                TextInput::make('file_size_bytes')->label('单页大小(字节)')->numeric()->default(0),
            ]);
    }
}
