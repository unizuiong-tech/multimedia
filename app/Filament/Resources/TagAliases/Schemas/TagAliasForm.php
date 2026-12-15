<?php

namespace App\Filament\Resources\TagAliases\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class TagAliasForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('group_code')
                    ->required()
                    ->default('general'),
                TextInput::make('alias_name')
                    ->required(),
                TextInput::make('canonical_tag_id')
                    ->required()
                    ->numeric(),
            ]);
    }
}
