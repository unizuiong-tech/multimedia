<?php

namespace App\Filament\Resources\ChapterVolumes\Pages;

use App\Filament\Resources\ChapterVolumes\ChapterVolumeResource;
use Filament\Resources\Pages\CreateRecord;

class CreateChapterVolume extends CreateRecord
{
    protected static string $resource = ChapterVolumeResource::class;
    protected static ?string $title = '新建分季 / 分卷';
    protected static ?string $breadcrumb = '新建';
}
