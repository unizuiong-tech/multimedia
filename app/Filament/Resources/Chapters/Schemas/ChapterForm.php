<?php

namespace App\Filament\Resources\Chapters\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;

class ChapterForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('admin_id')->label('创建/操作管理员')->numeric()->default(0),
                TextInput::make('work_id')->label('所属作品')->required()->numeric(),
                TextInput::make('volume_id')->label('所属分季/分卷')->numeric(),
                TextInput::make('sort_order')->label('排序号')->numeric()->default(0),
                TextInput::make('title')->label('章节/分集标题')->required(),
                TextInput::make('access_type')->label('默认访问权限')->numeric()->default(0),
                TextInput::make('default_price')->label('默认单章/单集价格')->numeric()->default(0),
                TextInput::make('chapter_status')->label('章节状态')->numeric()->default(0),
            ]);
    }
}
