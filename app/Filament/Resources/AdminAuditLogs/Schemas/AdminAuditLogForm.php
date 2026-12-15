<?php

namespace App\Filament\Resources\AdminAuditLogs\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;

class AdminAuditLogForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('admin_id')->label('操作管理员')->numeric()->default(0),
                TextInput::make('client_ip')->label('操作来源IP')->default(''),
                Textarea::make('detail_summary')->label('操作摘要或字段变更说明')->default('')->columnSpanFull(),
            ]);
    }
}
