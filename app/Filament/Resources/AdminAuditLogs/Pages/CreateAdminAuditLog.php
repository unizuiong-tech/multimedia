<?php

namespace App\Filament\Resources\AdminAuditLogs\Pages;

use App\Filament\Resources\AdminAuditLogs\AdminAuditLogResource;
use Filament\Resources\Pages\CreateRecord;

class CreateAdminAuditLog extends CreateRecord
{
    protected static string $resource = AdminAuditLogResource::class;
    protected static ?string $title = '新建操作日志';
    protected static ?string $breadcrumb = '新建';
}
