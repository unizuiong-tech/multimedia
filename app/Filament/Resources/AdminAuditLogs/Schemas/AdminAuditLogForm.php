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
                TextInput::make('admin_id')->numeric()->default(0),
                TextInput::make('client_ip')->default(''),
                Textarea::make('detail_summary')->default('')->columnSpanFull(),
            ]);
    }
}
