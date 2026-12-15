<?php

namespace App\Filament\Resources\AdminAuditLogs;

use App\Filament\Resources\AdminAuditLogs\Pages\CreateAdminAuditLog;
use App\Filament\Resources\AdminAuditLogs\Pages\EditAdminAuditLog;
use App\Filament\Resources\AdminAuditLogs\Pages\ListAdminAuditLogs;
use App\Filament\Resources\AdminAuditLogs\Schemas\AdminAuditLogForm;
use App\Filament\Resources\AdminAuditLogs\Tables\AdminAuditLogsTable;
use App\Models\AdminAuditLog;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class AdminAuditLogResource extends Resource
{
    protected static ?string $model = AdminAuditLog::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $navigationLabel = '后台操作日志';
    protected static string|\UnitEnum|null $navigationGroup = '系统管理';
    protected static ?string $modelLabel = '操作日志';
    protected static ?string $pluralModelLabel = '后台操作日志';
    protected static ?string $breadcrumb = '后台操作日志';

    public static function form(Schema $schema): Schema
    {
        return AdminAuditLogForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AdminAuditLogsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListAdminAuditLogs::route('/'),
            'create' => CreateAdminAuditLog::route('/create'),
            'edit' => EditAdminAuditLog::route('/{record}/edit'),
        ];
    }
}
