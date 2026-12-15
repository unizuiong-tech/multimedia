<?php

namespace App\Filament\Resources\FileCleanupQueues\Pages;

use App\Filament\Resources\FileCleanupQueues\FileCleanupQueueResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListFileCleanupQueues extends ListRecords
{
    protected static string $resource = FileCleanupQueueResource::class;
    protected static ?string $title = '待清理文件';
    protected static ?string $breadcrumb = '列表';

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('添加 待清理文件'),
        ];
    }
}
