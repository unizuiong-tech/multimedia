<?php

namespace App\Filament\Resources\UserReadHistories\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;

class UserReadHistoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('user_id')->label('用户')->required()->numeric(),
                TextInput::make('work_id')->label('作品')->required()->numeric(),
                TextInput::make('chapter_id')->label('最后观看/阅读章节')->required()->numeric(),
                TextInput::make('chapter_title')->label('章节标题')->default(''),
                TextInput::make('content_type')->label('内容类型')->required(),
                TextInput::make('progress_value')->label('进度值')->numeric()->default(0),
                TextInput::make('progress_unit')->label('进度单位')->default('sec'),
            ]);
    }
}
