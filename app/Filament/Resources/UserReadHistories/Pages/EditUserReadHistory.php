<?php

namespace App\Filament\Resources\UserReadHistories\Pages;

use App\Filament\Resources\UserReadHistories\UserReadHistoryResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditUserReadHistory extends EditRecord
{
    protected static string $resource = UserReadHistoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
