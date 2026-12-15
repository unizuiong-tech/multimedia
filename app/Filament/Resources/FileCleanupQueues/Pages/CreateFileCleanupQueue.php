<?php

namespace App\Filament\Resources\FileCleanupQueues\Pages;

use App\Filament\Resources\FileCleanupQueues\FileCleanupQueueResource;
use Filament\Resources\Pages\CreateRecord;

class CreateFileCleanupQueue extends CreateRecord
{
    protected static string $resource = FileCleanupQueueResource::class;
}
