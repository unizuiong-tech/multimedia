<?php

namespace App\Filament\Resources\UserReadHistories\Pages;

use App\Filament\Resources\UserReadHistories\UserReadHistoryResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditUserReadHistory extends EditRecord
{
    protected static string $resource = UserReadHistoryResource::class;
    protected static ?string $title = '编辑浏览阅读进度';
    protected static ?string $breadcrumb = '编辑';

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()->label('删除'),
        ];
    }
}
