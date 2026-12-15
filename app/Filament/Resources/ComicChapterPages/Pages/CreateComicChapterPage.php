<?php

namespace App\Filament\Resources\ComicChapterPages\Pages;

use App\Filament\Resources\ComicChapterPages\ComicChapterPageResource;
use Filament\Resources\Pages\CreateRecord;

class CreateComicChapterPage extends CreateRecord
{
    protected static string $resource = ComicChapterPageResource::class;
    protected static ?string $title = '新建漫画单页';
    protected static ?string $breadcrumb = '新建';
}
