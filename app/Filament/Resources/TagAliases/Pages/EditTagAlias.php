<?php

namespace App\Filament\Resources\TagAliases\Pages;

use App\Filament\Resources\TagAliases\TagAliasResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditTagAlias extends EditRecord
{
    protected static string $resource = TagAliasResource::class;
    protected static ?string $title = '编辑标签同义词';
    protected static ?string $breadcrumb = '编辑';

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()->label('删除'),
        ];
    }
}
