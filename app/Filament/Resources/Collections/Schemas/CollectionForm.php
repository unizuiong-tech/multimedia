<?php

namespace App\Filament\Resources\Collections\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;

class CollectionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('admin_id')->label('创建/操作管理员')->numeric()->default(0),
                TextInput::make('content_type')->label('合集类型')->default('mixed'),
                TextInput::make('title')->label('合集标题')->required(),
                TextInput::make('cover_path')->label('合集封面路径')->default(''),
                Textarea::make('summary')->label('合集简介')->default('')->columnSpanFull(),
                TextInput::make('publish_status')->label('状态')->numeric()->default(1),
            ]);
    }
}
