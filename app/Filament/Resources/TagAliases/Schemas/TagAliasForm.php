<?php

namespace App\Filament\Resources\TagAliases\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class TagAliasForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('group_code')
                    ->label('所属分组')
                    ->required()
                    ->default('general'),
                TextInput::make('alias_name')
                    ->label('同义词/别名')
                    ->required(),
                Select::make('canonical_tag_id')
                    ->label('归并到的标准主标签')
                    ->relationship('canonicalTag', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),
            ]);
    }
}
