<?php

namespace App\Filament\Resources\UserChapterUnlocks\Pages;

use App\Filament\Resources\UserChapterUnlocks\UserChapterUnlockResource;
use Filament\Resources\Pages\CreateRecord;

class CreateUserChapterUnlock extends CreateRecord
{
    protected static string $resource = UserChapterUnlockResource::class;
    protected static ?string $title = '新建章节解锁';
    protected static ?string $breadcrumb = '新建';
}
