<?php

namespace App\Filament\Resources\ChapterVolumes\Pages;

use App\Filament\Resources\ChapterVolumes\ChapterVolumeResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListChapterVolumes extends ListRecords
{
    protected static string $resource = ChapterVolumeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
