<?php

namespace App\Filament\Resources\WorkTags\Pages;

use App\Filament\Resources\WorkTags\WorkTagsResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListWorkTags extends ListRecords
{
    protected static string $resource = WorkTagsResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
