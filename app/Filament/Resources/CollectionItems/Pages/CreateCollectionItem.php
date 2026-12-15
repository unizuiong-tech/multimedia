<?php

namespace App\Filament\Resources\CollectionItems\Pages;

use App\Filament\Resources\CollectionItems\CollectionItemResource;
use Filament\Resources\Pages\CreateRecord;

class CreateCollectionItem extends CreateRecord
{
    protected static string $resource = CollectionItemResource::class;
    protected static ?string $title = '新建合集明细';
    protected static ?string $breadcrumb = '新建';
}
