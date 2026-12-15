<?php

namespace App\Filament\Resources\UserChapterUnlocks\Pages;

use App\Filament\Resources\UserChapterUnlocks\UserChapterUnlockResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListUserChapterUnlocks extends ListRecords
{
    protected static string $resource = UserChapterUnlockResource::class;
    protected static ?string $title = '用户章节解锁';
    protected static ?string $breadcrumb = '列表';

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('添加 章节解锁'),
        ];
    }
}
