<?php

namespace App\Filament\Resources\FileCleanupQueues\Pages;

use App\Filament\Resources\FileCleanupQueues\FileCleanupQueueResource;
use Filament\Resources\Pages\CreateRecord;

class CreateFileCleanupQueue extends CreateRecord
{
    protected static string $resource = FileCleanupQueueResource::class;
    protected static ?string $title = '新建待清理文件';
    protected static ?string $breadcrumb = '新建';
}
