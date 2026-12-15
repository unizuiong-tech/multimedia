<?php

namespace App\Filament\Resources\UserReadHistories\Pages;

use App\Filament\Resources\UserReadHistories\UserReadHistoryResource;
use Filament\Resources\Pages\CreateRecord;

class CreateUserReadHistory extends CreateRecord
{
    protected static string $resource = UserReadHistoryResource::class;
    protected static ?string $title = '新建浏览阅读进度';
    protected static ?string $breadcrumb = '新建';
}
