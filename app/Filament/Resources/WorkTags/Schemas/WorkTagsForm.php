<?php

namespace App\Filament\Resources\WorkTags\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class WorkTagsForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('work_id')
                    ->label('作品')
                    ->required()
                    ->numeric(),
                TextInput::make('tag_id')
                    ->label('标准标签')
                    ->required()
                    ->numeric(),
            ]);
    }
}
