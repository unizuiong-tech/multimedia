<?php

namespace App\Filament\Resources\UserChapterUnlocks\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;

class UserChapterUnlockForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('user_id')->label('用户')->required()->numeric(),
                TextInput::make('work_id')->label('作品')->required()->numeric(),
                TextInput::make('chapter_id')->label('章节/单视频')->required()->numeric(),
                TextInput::make('content_type')->label('内容类型')->required(),
                TextInput::make('unlock_source')->label('解锁来源')->default('coin'),
                TextInput::make('paid_amount')->label('实际消耗书币/金额')->numeric()->default(0),
                TextInput::make('order_no')->label('关联订单号')->default(''),
            ]);
    }
}
