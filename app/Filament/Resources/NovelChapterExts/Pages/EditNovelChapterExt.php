<?php

namespace App\Filament\Resources\NovelChapterExts\Pages;

use App\Filament\Resources\NovelChapterExts\NovelChapterExtResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditNovelChapterExt extends EditRecord
{
    protected static string $resource = NovelChapterExtResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
