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
                TextInput::make('collection_id')->label('合集')->required()->numeric(),
                TextInput::make('item_type')->label('条目类型')->required(),
                TextInput::make('work_id')->label('关联作品')->required()->numeric(),
                TextInput::make('chapter_id')->label('章节')->numeric()->default(0),
                TextInput::make('sort_order')->label('合集内排序')->numeric()->default(0),
            ]);
    }
}
