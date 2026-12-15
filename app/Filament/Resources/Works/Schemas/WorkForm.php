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
                TextInput::make('title')->label('作品标题')->required(),
                TextInput::make('sub_title')->label('副标题/别名')->default(''),
                TextInput::make('content_type')->label('内容类型')->required(),
                TextInput::make('author')->label('作者/UP主/制作方')->default(''),
                Textarea::make('summary')->label('作品简介')->default('')->columnSpanFull(),
                TextInput::make('cover_path')->label('当前封面路径')->default(''),
                TextInput::make('publish_status')->label('发布状态')->numeric()->default(0),
                TextInput::make('chapter_count')->label('已发布章节/分集总数')->numeric()->default(0),
                TextInput::make('view_count')->label('浏览/播放量')->numeric()->default(0),
                TextInput::make('fav_count')->label('收藏量')->numeric()->default(0),
                TextInput::make('admin_id')->label('创建/操作管理员ID')->numeric()->default(0),
            ]);
    }
}
