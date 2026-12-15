<?php

namespace App\Filament\Resources\ChapterVolumes\Pages;

use App\Filament\Resources\ChapterVolumes\ChapterVolumeResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditChapterVolume extends EditRecord
{
    protected static string $resource = ChapterVolumeResource::class;
    protected static ?string $title = '编辑分季 / 分卷';
    protected static ?string $breadcrumb = '编辑';

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()->label('删除'),
        ];
    }
}
