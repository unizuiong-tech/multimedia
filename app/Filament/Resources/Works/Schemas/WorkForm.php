<?php

namespace App\Filament\Resources\Works\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;

class WorkForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')->required(),
                TextInput::make('sub_title')->default(''),
                TextInput::make('content_type')->required(),
                TextInput::make('author')->default(''),
                Textarea::make('summary')->default('')->columnSpanFull(),
                TextInput::make('cover_path')->default(''),
                TextInput::make('publish_status')->numeric()->default(0),
                TextInput::make('chapter_count')->numeric()->default(0),
                TextInput::make('view_count')->numeric()->default(0),
                TextInput::make('fav_count')->numeric()->default(0),
                TextInput::make('admin_id')->numeric()->default(0),
            ]);
    }
}
