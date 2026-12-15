<?php

namespace App\Filament\Resources\VideoChapterExts\Pages;

use App\Filament\Resources\VideoChapterExts\VideoChapterExtResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditVideoChapterExt extends EditRecord
{
    protected static string $resource = VideoChapterExtResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
