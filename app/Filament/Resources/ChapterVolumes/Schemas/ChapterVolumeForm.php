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
                TextInput::make('work_id')->label('所属作品')->required()->numeric(),
                TextInput::make('sort_order')->label('分卷排序')->numeric()->default(0),
                TextInput::make('title')->label('分卷/分季标题')->required(),
                TextInput::make('cover_path')->label('分卷封面路径')->default(''),
            ]);
    }
}
