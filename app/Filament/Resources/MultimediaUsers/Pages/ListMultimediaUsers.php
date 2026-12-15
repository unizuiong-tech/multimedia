<?php

namespace App\Filament\Resources\MultimediaUsers\Pages;

use App\Filament\Resources\MultimediaUsers\MultimediaUserResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListMultimediaUsers extends ListRecords
{
    protected static string $resource = MultimediaUserResource::class;
    protected static ?string $title = '用户';
    protected static ?string $breadcrumb = '列表';

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('添加 用户'),
        ];
    }
}
