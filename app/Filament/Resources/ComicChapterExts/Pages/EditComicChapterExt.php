<?php

namespace App\Filament\Resources\ComicChapterExts\Pages;

use App\Filament\Resources\ComicChapterExts\ComicChapterExtResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditComicChapterExt extends EditRecord
{
    protected static string $resource = ComicChapterExtResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
