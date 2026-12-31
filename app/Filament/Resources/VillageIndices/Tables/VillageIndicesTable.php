<?php

namespace App\Filament\Resources\VillageIndices\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class VillageIndicesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('year', 'desc')
            ->columns([
                TextColumn::make('year')
                    ->label('Tahun')
                    ->sortable(),
                TextColumn::make('idm_status')
                    ->label('Status IDM')
                    ->badge()
                    ->color(fn (?string $state): string => match ($state) {
                        'Mandiri', 'Maju' => 'success',
                        'Berkembang' => 'info',
                        'Tertinggal', 'Sangat Tertinggal' => 'warning',
                        default => 'gray',
                    }),
                TextColumn::make('idm_score')
                    ->label('Skor IDM')
                    ->formatStateUsing(fn ($state): string => filled($state) ? number_format((float) $state, 4, ',', '.') : '-')
                    ->sortable(),
                TextColumn::make('idm_iks')
                    ->label('IKS')
                    ->tooltip('Indeks Ketahanan Sosial')
                    ->formatStateUsing(fn ($state): string => filled($state) ? number_format((float) $state, 4, ',', '.') : '-')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('idm_ike')
                    ->label('IKE')
                    ->tooltip('Indeks Ketahanan Ekonomi')
                    ->formatStateUsing(fn ($state): string => filled($state) ? number_format((float) $state, 4, ',', '.') : '-')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('idm_ikl')
                    ->label('IKL')
                    ->tooltip('Indeks Ketahanan Lingkungan')
                    ->formatStateUsing(fn ($state): string => filled($state) ? number_format((float) $state, 4, ',', '.') : '-')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('sdgs_score')
                    ->label('Skor SDGs')
                    ->formatStateUsing(fn ($state): string => filled($state) ? number_format((float) $state, 2, ',', '.') : '-')
                    ->sortable(),
            ])
            ->filters([])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
