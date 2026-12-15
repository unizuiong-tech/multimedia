<?php

namespace App\Filament\Resources\UserChapterUnlocks\Pages;

use App\Filament\Resources\UserChapterUnlocks\UserChapterUnlockResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditUserChapterUnlock extends EditRecord
{
    protected static string $resource = UserChapterUnlockResource::class;
    protected static ?string $title = '编辑章节解锁';
    protected static ?string $breadcrumb = '编辑';

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()->label('删除'),
        ];
    }
}
