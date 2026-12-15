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
                TextInput::make('admin_id')->numeric()->default(0),
                TextInput::make('content_type')->default('mixed'),
                TextInput::make('title')->required(),
                TextInput::make('cover_path')->default(''),
                Textarea::make('summary')->default('')->columnSpanFull(),
                TextInput::make('publish_status')->numeric()->default(1),
            ]);
    }
}
