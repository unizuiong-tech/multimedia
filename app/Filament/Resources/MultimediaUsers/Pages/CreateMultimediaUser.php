<?php

namespace App\Filament\Resources\MultimediaUsers\Pages;

use App\Filament\Resources\MultimediaUsers\MultimediaUserResource;
use Filament\Resources\Pages\CreateRecord;

class CreateMultimediaUser extends CreateRecord
{
    protected static string $resource = MultimediaUserResource::class;
    protected static ?string $title = '新建用户';
    protected static ?string $breadcrumb = '新建';
}
