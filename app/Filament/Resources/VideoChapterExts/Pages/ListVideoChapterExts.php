<?php

namespace App\Filament\Resources\VideoChapterExts\Pages;

use App\Filament\Resources\VideoChapterExts\VideoChapterExtResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListVideoChapterExts extends ListRecords
{
    protected static string $resource = VideoChapterExtResource::class;
    protected static ?string $title = '视频分集';
    protected static ?string $breadcrumb = '列表';

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('添加 视频分集'),
        ];
    }
}
