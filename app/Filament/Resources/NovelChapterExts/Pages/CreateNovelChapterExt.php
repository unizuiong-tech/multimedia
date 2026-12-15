<?php

namespace App\Filament\Resources\NovelChapterExts\Pages;

use App\Filament\Resources\NovelChapterExts\NovelChapterExtResource;
use Filament\Resources\Pages\CreateRecord;

class CreateNovelChapterExt extends CreateRecord
{
    protected static string $resource = NovelChapterExtResource::class;
    protected static ?string $title = '新建小说章节';
    protected static ?string $breadcrumb = '新建';
}
