<?php

namespace App\Filament\Resources\WorkTags\Pages;

use App\Filament\Resources\WorkTags\WorkTagsResource;
use Filament\Resources\Pages\CreateRecord;

class CreateWorkTags extends CreateRecord
{
    protected static string $resource = WorkTagsResource::class;
    protected static ?string $title = '新建作品标签';
    protected static ?string $breadcrumb = '新建';
}
