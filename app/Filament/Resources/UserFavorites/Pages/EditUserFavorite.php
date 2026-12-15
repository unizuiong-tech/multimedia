<?php

namespace App\Filament\Resources\UserFavorites\Pages;

use App\Filament\Resources\UserFavorites\UserFavoriteResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditUserFavorite extends EditRecord
{
    protected static string $resource = UserFavoriteResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
