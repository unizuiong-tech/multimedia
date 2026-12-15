<?php

namespace App\Filament\Resources\UserChapterUnlocks\Pages;

use App\Filament\Resources\UserChapterUnlocks\UserChapterUnlockResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListUserChapterUnlocks extends ListRecords
{
    protected static string $resource = UserChapterUnlockResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
