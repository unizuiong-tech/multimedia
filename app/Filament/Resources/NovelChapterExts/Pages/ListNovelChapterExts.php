<?php

namespace App\Filament\Resources\NovelChapterExts\Pages;

use App\Filament\Resources\NovelChapterExts\NovelChapterExtResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListNovelChapterExts extends ListRecords
{
    protected static string $resource = NovelChapterExtResource::class;
    protected static ?string $title = '小说章节';
    protected static ?string $breadcrumb = '列表';

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('添加 小说章节'),
        ];
    }
}
