<?php

namespace App\Filament\Resources\WorkTags\Pages;

use App\Filament\Resources\WorkTags\WorkTagsResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListWorkTags extends ListRecords
{
    protected static string $resource = WorkTagsResource::class;
    protected static ?string $title = '作品标签关联';
    protected static ?string $breadcrumb = '列表';

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('添加 作品标签'),
        ];
    }
}
