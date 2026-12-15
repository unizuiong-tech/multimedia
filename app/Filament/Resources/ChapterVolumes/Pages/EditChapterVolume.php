<?php

namespace App\Filament\Resources\ChapterVolumes\Pages;

use App\Filament\Resources\ChapterVolumes\ChapterVolumeResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditChapterVolume extends EditRecord
{
    protected static string $resource = ChapterVolumeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
