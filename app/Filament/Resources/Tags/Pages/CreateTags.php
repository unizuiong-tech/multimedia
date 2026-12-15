<?php

namespace App\Filament\Resources\Tags\Pages;

use App\Models\Tags;
use App\Filament\Resources\Tags\TagsResource;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\UniqueConstraintViolationException;

class CreateTags extends CreateRecord
{
    protected static string $resource = TagsResource::class;
    protected static ?string $title = '新建标签';
    protected static ?string $breadcrumb = '新建';

    protected function getRedirectUrl(): string
    {
        return static::getResource()::getUrl('index');
    }
    
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $exists = Tags::withTrashed()
            ->where('group_code', $data['group_code'] ?? null)
            ->where('name', $data['name'] ?? null)
            ->exists();

        if ($exists) {
            Notification::make()
                ->title('保存失败')
                ->body('该分组下已存在相同的名称（' . ($data['name'] ?? '') . '），请勿重复添加。')
                ->danger()
                ->send();

            $this->halt();
        }

        return $data;
    }

    
}
