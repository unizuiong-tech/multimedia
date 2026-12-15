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
                TextInput::make('file_path')->required(),
                TextInput::make('file_kind')->required()->default('file'),
                TextInput::make('cleanup_reason')->required(),
                TextInput::make('admin_id')->numeric()->default(0),
                TextInput::make('cleanup_status')->numeric()->default(0),
                TextInput::make('delete_after_at')->required(),
                TextInput::make('cleaned_at'),
            ]);
    }
}
