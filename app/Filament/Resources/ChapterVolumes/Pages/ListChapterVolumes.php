<?php

namespace App\Filament\Resources\ChapterVolumes\Pages;

use App\Filament\Resources\ChapterVolumes\ChapterVolumeResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListChapterVolumes extends ListRecords
{
    protected static string $resource = ChapterVolumeResource::class;
    protected static ?string $title = '分季 / 分卷';
    protected static ?string $breadcrumb = '列表';

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('添加 分季 / 分卷'),
        ];
    }
}
