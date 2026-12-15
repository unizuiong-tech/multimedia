<?php

namespace App\Filament\Resources\ComicChapterPages\Pages;

use App\Filament\Resources\ComicChapterPages\ComicChapterPageResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditComicChapterPage extends EditRecord
{
    protected static string $resource = ComicChapterPageResource::class;
    protected static ?string $title = '编辑漫画单页';
    protected static ?string $breadcrumb = '编辑';

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()->label('删除'),
        ];
    }
}
