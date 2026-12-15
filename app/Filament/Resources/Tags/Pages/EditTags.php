<?php

namespace App\Filament\Resources\Tags\Pages;

use App\Filament\Resources\Tags\TagsResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class EditTags extends EditRecord
{
    protected static string $resource = TagsResource::class;
    protected static ?string $title = '编辑标签';
    protected static ?string $breadcrumb = '编辑';

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()->label('删除'),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return static::getResource()::getUrl('index');
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $validator = Validator::make($data, [
            'name' => [
                'required',
                Rule::unique('tags', 'name')
                    ->ignore($this->getRecord()->getKey())
                    // 若有联合唯一索引，按需加上分组条件：
                    // ->where('group', $data['group'] ?? $this->getRecord()->group),
            ],
            [
              'name.unique' => '该标签名称已存在，请换一个名称sss。',
            ]
        ]);

        if ($validator->fails()) {
            throw ValidationException::withMessages([
                'data.name' => $validator->errors()->first('name'),
            ]);
        }

        return $data;
    }
}