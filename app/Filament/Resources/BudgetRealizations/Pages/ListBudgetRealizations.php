<?php

namespace App\Filament\Resources\BudgetRealizations\Pages;

use App\Exceptions\SiskeudesException;
use App\Filament\Resources\BudgetRealizations\BudgetRealizationResource;
use App\Models\Setting;
use App\Services\SiskeudesService;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;

class ListBudgetRealizations extends ListRecords
{
    protected static string $resource = BudgetRealizationResource::class;

    protected function getHeaderActions(): array
    {
        $currentYear = (int) date('Y');
        $defaultYear = in_array($currentYear, SiskeudesService::SUPPORTED_YEARS, true)
            ? $currentYear
            : max(SiskeudesService::SUPPORTED_YEARS);

        $yearOptions = array_combine(
            SiskeudesService::SUPPORTED_YEARS,
            array_map(fn (int $year): string => 'Tahun '.$year, SiskeudesService::SUPPORTED_YEARS)
        );

        return [
            Action::make('syncSiskeudes')
                ->label('Sinkronkan Siskeudes')
                ->icon('heroicon-o-arrow-path')
                ->color('info')
                ->schema([
                    Select::make('year')
                        ->label('Tahun Anggaran')
                        ->options($yearOptions)
                        ->default($defaultYear)
                        ->required(),
                ])
                ->action(function (array $data, SiskeudesService $siskeudesService): void {
                    $kdDesa = trim((string) Setting::where('key', 'siskeudes_kd_desa')->value('value'));

                    if ($kdDesa === '') {
                        Notification::make()
                            ->danger()
                            ->title('Kode desa Siskeudes belum diatur')
                            ->body('Atur kode desa Siskeudes pada menu Pengaturan tab Integrasi Siskeudes terlebih dahulu.')
                            ->send();

                        return;
                    }

                    try {
                        $result = $siskeudesService->syncVillageYear($kdDesa, (int) $data['year']);

                        Notification::make()
                            ->success()
                            ->title('Sinkronisasi APBDes Siskeudes berhasil')
                            ->body("Data APBDes tahun {$result['year']} berhasil disinkronkan. {$result['synced_count']} pos anggaran diperbarui.")
                            ->send();
                    } catch (SiskeudesException $e) {
                        Notification::make()
                            ->danger()
                            ->title('Sinkronisasi APBDes Siskeudes gagal')
                            ->body($e->getMessage())
                            ->send();
                    }
                }),
        ];
    }
}
