<?php

namespace App\Filament\Resources\UserFavorites\Pages;

use App\Filament\Resources\UserFavorites\UserFavoriteResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditUserFavorite extends EditRecord
{
    protected static string $resource = UserFavoriteResource::class;
    protected static ?string $title = '编辑收藏';
    protected static ?string $breadcrumb = '编辑';

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()->label('删除'),
        ];
    }
}
