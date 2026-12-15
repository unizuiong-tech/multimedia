<?php

namespace App\Filament\Resources\NovelChapterExts\Pages;

use App\Filament\Resources\NovelChapterExts\NovelChapterExtResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditNovelChapterExt extends EditRecord
{
    protected static string $resource = NovelChapterExtResource::class;
    protected static ?string $title = '编辑小说章节';
    protected static ?string $breadcrumb = '编辑';

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()->label('删除'),
        ];
    }
}
