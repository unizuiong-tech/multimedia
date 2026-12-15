<?php

namespace App\Filament\Resources\NovelChapterExts\Pages;

use App\Filament\Resources\NovelChapterExts\NovelChapterExtResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListNovelChapterExts extends ListRecords
{
    protected static string $resource = NovelChapterExtResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
