<?php

namespace App\Filament\Resources\ComicChapterPages\Pages;

use App\Filament\Resources\ComicChapterPages\ComicChapterPageResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListComicChapterPages extends ListRecords
{
    protected static string $resource = ComicChapterPageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
