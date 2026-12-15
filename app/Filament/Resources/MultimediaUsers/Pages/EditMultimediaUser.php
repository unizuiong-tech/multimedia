<?php

namespace App\Filament\Resources\MultimediaUsers\Pages;

use App\Filament\Resources\MultimediaUsers\MultimediaUserResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditMultimediaUser extends EditRecord
{
    protected static string $resource = MultimediaUserResource::class;
    protected static ?string $title = '编辑用户';
    protected static ?string $breadcrumb = '编辑';

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()->label('删除'),
        ];
    }
}
