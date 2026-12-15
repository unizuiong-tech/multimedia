<?php

namespace App\Filament\Resources\MultimediaUsers\Pages;

use App\Filament\Resources\MultimediaUsers\MultimediaUserResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditMultimediaUser extends EditRecord
{
    protected static string $resource = MultimediaUserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
