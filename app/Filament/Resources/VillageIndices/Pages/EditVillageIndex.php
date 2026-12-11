<?php

namespace App\Filament\Resources\VillageIndices\Pages;

use App\Filament\Resources\VillageIndices\VillageIndexResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditVillageIndex extends EditRecord
{
    protected static string $resource = VillageIndexResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
