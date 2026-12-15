<?php

namespace App\Filament\Resources\FileCleanupQueues\Pages;

use App\Filament\Resources\FileCleanupQueues\FileCleanupQueueResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListFileCleanupQueues extends ListRecords
{
    protected static string $resource = FileCleanupQueueResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
