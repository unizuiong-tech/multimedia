<?php

namespace App\Filament\Resources\VideoChapterExts\Pages;

use App\Filament\Resources\VideoChapterExts\VideoChapterExtResource;
use Filament\Resources\Pages\CreateRecord;

class CreateVideoChapterExt extends CreateRecord
{
    protected static string $resource = VideoChapterExtResource::class;
    protected static ?string $title = '新建视频分集';
    protected static ?string $breadcrumb = '新建';
}
