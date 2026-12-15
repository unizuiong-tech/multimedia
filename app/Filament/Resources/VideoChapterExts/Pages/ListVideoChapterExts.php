<?php

namespace App\Filament\Resources\VideoChapterExts\Pages;

use App\Filament\Resources\VideoChapterExts\VideoChapterExtResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListVideoChapterExts extends ListRecords
{
    protected static string $resource = VideoChapterExtResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
