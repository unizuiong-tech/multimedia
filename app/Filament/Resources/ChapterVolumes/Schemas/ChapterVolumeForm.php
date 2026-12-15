<?php

namespace App\Filament\Resources\ChapterVolumes\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;

class ChapterVolumeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('work_id')->required()->numeric(),
                TextInput::make('sort_order')->numeric()->default(0),
                TextInput::make('title')->required(),
                TextInput::make('cover_path')->default(''),
            ]);
    }
}
