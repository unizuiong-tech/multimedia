<?php

namespace App\Filament\Resources\TagAliases\Pages;

use App\Filament\Resources\TagAliases\TagAliasResource;
use Filament\Resources\Pages\CreateRecord;

class CreateTagAlias extends CreateRecord
{
    protected static string $resource = TagAliasResource::class;
    protected static ?string $title = '新建标签同义词';
    protected static ?string $breadcrumb = '新建';
}
