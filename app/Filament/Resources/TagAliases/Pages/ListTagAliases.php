<?php

namespace App\Filament\Resources\TagAliases\Pages;

use App\Filament\Resources\TagAliases\TagAliasResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListTagAliases extends ListRecords
{
    protected static string $resource = TagAliasResource::class;
    protected static ?string $title = '标签同义词映射';
    protected static ?string $breadcrumb = '列表';

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('添加 标签同义词'),
        ];
    }
}
