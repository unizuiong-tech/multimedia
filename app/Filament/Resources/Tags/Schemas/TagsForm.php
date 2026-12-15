<?php

namespace App\Filament\Resources\Tags\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Utilities\Get;
use Illuminate\Validation\Rules\Unique;


class TagsForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('group_code')
                    ->label('标签分组')
                    ->required()
                    ->default('general'),
                TextInput::make('name')
                    ->label('标准标签名称')
                    ->required()
                    ->unique(
                        ignoreRecord: true,
                        // 如果 uk_group_name 是联合唯一索引，把下面的 'group' 替换成实际分组字段名；单列唯一可删掉 modifyRuleUsing
                        // modifyRuleUsing: function (Unique $rule, Get $get): Unique {
                        //     return $rule->where('group', $get('group'));
                        // },
                    )
                    ->validationMessages([
                        'unique' => '该标签名称已存在，请换一个名称。',
                    ]),
                TextInput::make('sort_order')
                    ->label('同组内展示排序')
                    ->required()
                    ->numeric()
                    ->default(0),
            ]);
    }
}
