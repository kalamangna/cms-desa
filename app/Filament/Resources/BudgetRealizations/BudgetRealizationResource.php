<?php

namespace App\Filament\Resources\BudgetRealizations;

use App\Filament\Resources\BudgetRealizations\Pages\ListBudgetRealizations;
use App\Filament\Resources\BudgetRealizations\Tables\BudgetRealizationsTable;
use App\Models\BudgetRealization;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class BudgetRealizationResource extends Resource
{
    protected static ?string $model = BudgetRealization::class;

    protected static string|\UnitEnum|null $navigationGroup = 'Transparansi';

    protected static ?int $navigationSort = 1;

    public static function getModelLabel(): string
    {
        return 'APBDes';
    }

    public static function getPluralModelLabel(): string
    {
        return static::getModelLabel();
    }

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-banknotes';

    public static function table(Table $table): Table
    {
        return BudgetRealizationsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListBudgetRealizations::route('/'),
        ];
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit(Model $record): bool
    {
        return false;
    }

    public static function canDelete(Model $record): bool
    {
        return false;
    }

    public static function canDeleteAny(): bool
    {
        return false;
    }

    public static function canForceDelete(Model $record): bool
    {
        return false;
    }

    public static function canForceDeleteAny(): bool
    {
        return false;
    }

    public static function canRestore(Model $record): bool
    {
        return false;
    }

    public static function canRestoreAny(): bool
    {
        return false;
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}
