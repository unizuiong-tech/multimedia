<?php

namespace App\Filament\Resources\FileCleanupQueues\Pages;

use App\Filament\Resources\FileCleanupQueues\FileCleanupQueueResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditFileCleanupQueue extends EditRecord
{
    protected static string $resource = FileCleanupQueueResource::class;
    protected static ?string $title = '编辑待清理文件';
    protected static ?string $breadcrumb = '编辑';

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()->label('删除'),
        ];
    }
}
