<?php

namespace App\Filament\Resources\UserReadHistories\Pages;

use App\Filament\Resources\UserReadHistories\UserReadHistoryResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListUserReadHistories extends ListRecords
{
    protected static string $resource = UserReadHistoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
