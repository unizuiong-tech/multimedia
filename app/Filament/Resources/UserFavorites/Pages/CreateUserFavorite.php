<?php

namespace App\Filament\Resources\UserFavorites\Pages;

use App\Filament\Resources\UserFavorites\UserFavoriteResource;
use Filament\Resources\Pages\CreateRecord;

class CreateUserFavorite extends CreateRecord
{
    protected static string $resource = UserFavoriteResource::class;
    protected static ?string $title = '新建收藏';
    protected static ?string $breadcrumb = '新建';
}
