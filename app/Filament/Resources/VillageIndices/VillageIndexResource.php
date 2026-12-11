<?php

namespace App\Filament\Resources\VillageIndices;

use App\Filament\Resources\VillageIndices\Pages\CreateVillageIndex;
use App\Filament\Resources\VillageIndices\Pages\EditVillageIndex;
use App\Filament\Resources\VillageIndices\Pages\ListVillageIndices;
use App\Filament\Resources\VillageIndices\Schemas\VillageIndexForm;
use App\Filament\Resources\VillageIndices\Tables\VillageIndicesTable;
use App\Models\VillageIndex;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;

class VillageIndexResource extends Resource
{
    protected static ?string $model = VillageIndex::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-chart-bar-square';

    protected static string|\UnitEnum|null $navigationGroup = 'Profil';

    protected static ?string $navigationLabel = 'Indeks Desa';

    protected static ?int $navigationSort = 5;

    public static function getModelLabel(): string
    {
        return 'Indeks Desa';
    }

    public static function getPluralModelLabel(): string
    {
        return static::getModelLabel();
    }

    public static function form(Schema $schema): Schema
    {
        return VillageIndexForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return VillageIndicesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListVillageIndices::route('/'),
            'create' => CreateVillageIndex::route('/create'),
            'edit' => EditVillageIndex::route('/{record}/edit'),
        ];
    }
}
