<?php

namespace App\Filament\Resources\VillageIndices\Pages;

use App\Filament\Resources\VillageIndices\VillageIndexResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListVillageIndices extends ListRecords
{
    protected static string $resource = VillageIndexResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
