<?php

namespace App\Filament\Resources\UserReadHistories\Pages;

use App\Filament\Resources\UserReadHistories\UserReadHistoryResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListUserReadHistories extends ListRecords
{
    protected static string $resource = UserReadHistoryResource::class;
    protected static ?string $title = '用户浏览阅读进度';
    protected static ?string $breadcrumb = '列表';

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('添加 浏览阅读进度'),
        ];
    }
}
