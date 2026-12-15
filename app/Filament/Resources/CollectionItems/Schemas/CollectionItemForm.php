<?php

namespace App\Filament\Resources\CollectionItems\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;

class CollectionItemForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('collection_id')->required()->numeric(),
                TextInput::make('item_type')->required(),
                TextInput::make('work_id')->required()->numeric(),
                TextInput::make('chapter_id')->numeric()->default(0),
                TextInput::make('sort_order')->numeric()->default(0),
            ]);
    }
}
