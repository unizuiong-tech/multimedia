<?php

namespace App\Filament\Resources\UserFavorites\Pages;

use App\Filament\Resources\UserFavorites\UserFavoriteResource;
use Filament\Resources\Pages\CreateRecord;

class CreateUserFavorite extends CreateRecord
{
    protected static string $resource = UserFavoriteResource::class;
}
