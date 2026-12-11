<?php

namespace App\Filament\Resources\VillageIndices\Pages;

use App\Filament\Resources\VillageIndices\VillageIndexResource;
use Filament\Resources\Pages\CreateRecord;

class CreateVillageIndex extends CreateRecord
{
    protected static string $resource = VillageIndexResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
