<?php

namespace App\Filament\Resources\FileCleanupQueues\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;

class FileCleanupQueueForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('file_path')->label('待清理文件路径')->required(),
                TextInput::make('file_kind')->label('清理类型')->required()->default('file'),
                TextInput::make('cleanup_reason')->label('入队原因')->required(),
                TextInput::make('admin_id')->label('触发操作管理员')->numeric()->default(0),
                TextInput::make('cleanup_status')->label('处理状态')->numeric()->default(0),
                TextInput::make('delete_after_at')->label('允许执行物理删除时间')->required(),
                TextInput::make('cleaned_at')->label('实际物理删除完成时间'),
            ]);
    }
}
