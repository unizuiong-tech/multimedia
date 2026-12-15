<?php

namespace App\Filament\Resources\ComicChapterPages\Pages;

use App\Filament\Resources\ComicChapterPages\ComicChapterPageResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListComicChapterPages extends ListRecords
{
    protected static string $resource = ComicChapterPageResource::class;
    protected static ?string $title = '漫画单页';
    protected static ?string $breadcrumb = '列表';

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('添加 漫画单页'),
        ];
    }
}
