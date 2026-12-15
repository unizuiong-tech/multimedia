<?php

namespace App\Filament\Resources\ComicChapterExts\Pages;

use App\Filament\Resources\ComicChapterExts\ComicChapterExtResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListComicChapterExts extends ListRecords
{
    protected static string $resource = ComicChapterExtResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
