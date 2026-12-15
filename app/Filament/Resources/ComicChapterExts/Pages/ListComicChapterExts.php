<?php

namespace App\Filament\Resources\ComicChapterExts\Pages;

use App\Filament\Resources\ComicChapterExts\ComicChapterExtResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListComicChapterExts extends ListRecords
{
    protected static string $resource = ComicChapterExtResource::class;
    protected static ?string $title = '漫画章节';
    protected static ?string $breadcrumb = '列表';

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('添加 漫画章节'),
        ];
    }
}
