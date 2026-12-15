<?php

namespace App\Filament\Resources\UserFavorites\Pages;

use App\Filament\Resources\UserFavorites\UserFavoriteResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListUserFavorites extends ListRecords
{
    protected static string $resource = UserFavoriteResource::class;
    protected static ?string $title = '用户收藏';
    protected static ?string $breadcrumb = '列表';

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('添加 收藏'),
        ];
    }
}
