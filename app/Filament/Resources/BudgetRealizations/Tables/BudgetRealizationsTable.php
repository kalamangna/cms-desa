<?php

namespace App\Filament\Resources\BudgetRealizations\Tables;

use App\Models\BudgetRealization;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class BudgetRealizationsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('year', 'desc')
            ->emptyStateHeading('Belum ada data APBDes')
            ->emptyStateDescription('Pastikan Identitas Desa sudah diisi (atau SISKEUDES_KD_DESA di .env), lalu klik Sinkronkan Siskeudes.')
            ->columns([
                TextColumn::make('category.name')->label('Kategori')
                    ->sortable()
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('external_code')->label('Kode Rekening')
                    ->searchable()
                    ->placeholder('-')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('title')->label('Judul')
                    ->searchable(),
                TextColumn::make('year')->label('Tahun')
                    ->sortable(),
                TextColumn::make('budget_amount')->label('Anggaran')
                    ->money('IDR')
                    ->sortable(),
                TextColumn::make('realization_amount')->label('Realisasi')
                    ->money('IDR')
                    ->sortable(),
                TextColumn::make('percentage')
                    ->label('Serapan')
                    ->suffix('%')
                    ->getStateUsing(fn ($record) => number_format($record->percentage, 2, ',', '.')),
                TextColumn::make('synced_at')
                    ->label('Terakhir Disinkronkan')
                    ->dateTime('d/m/Y H:i')
                    ->placeholder('-')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('created_at')->label('Dibuat')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('year')
                    ->label('Tahun')
                    ->options(fn () => BudgetRealization::distinct()->orderByDesc('year')->pluck('year', 'year')->toArray()),
                SelectFilter::make('budget_category_id')
                    ->label('Kategori')
                    ->relationship('category', 'name')
                    ->searchable()
                    ->preload(),
            ]);
    }
}
