<?php

namespace App\Filament\Resources\VideoChapterExts\Pages;

use App\Filament\Resources\VideoChapterExts\VideoChapterExtResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditVideoChapterExt extends EditRecord
{
    protected static string $resource = VideoChapterExtResource::class;
    protected static ?string $title = '编辑视频分集';
    protected static ?string $breadcrumb = '编辑';

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()->label('删除'),
        ];
    }
}
