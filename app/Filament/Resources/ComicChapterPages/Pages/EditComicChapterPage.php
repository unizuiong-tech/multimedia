<?php

namespace App\Filament\Resources\ComicChapterPages\Pages;

use App\Filament\Resources\ComicChapterPages\ComicChapterPageResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditComicChapterPage extends EditRecord
{
    protected static string $resource = ComicChapterPageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
