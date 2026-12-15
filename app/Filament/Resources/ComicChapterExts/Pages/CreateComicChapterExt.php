<?php

namespace App\Filament\Resources\ComicChapterExts\Pages;

use App\Filament\Resources\ComicChapterExts\ComicChapterExtResource;
use Filament\Resources\Pages\CreateRecord;

class CreateComicChapterExt extends CreateRecord
{
    protected static string $resource = ComicChapterExtResource::class;
    protected static ?string $title = '新建漫画章节';
    protected static ?string $breadcrumb = '新建';
}
