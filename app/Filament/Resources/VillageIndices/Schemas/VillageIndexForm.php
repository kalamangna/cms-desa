<?php

namespace App\Filament\Resources\VillageIndices\Schemas;

use App\Models\VillageIndex;
use Closure;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class VillageIndexForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Capaian Indeks Desa')
                    ->columns(['default' => 1, 'md' => 2])
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('year')
                            ->label('Tahun Penilaian')
                            ->numeric()
                            ->default((int) date('Y'))
                            ->minValue(2015)
                            ->maxValue(2100)
                            ->unique(ignoreRecord: true)
                            ->placeholder('2026')
                            ->required(),
                        Select::make('idm_status')
                            ->label('Status IDM')
                            ->placeholder('Pilih Status')
                            ->options(VillageIndex::STATUS_OPTIONS)
                            ->native(false),
                        self::decimalScoreInput('idm_score', 'Skor IDM', '0,7854', 0, 1, 4, 'Skala 0 sampai 1.'),
                        self::decimalScoreInput('sdgs_score', 'Skor SDGs Desa', '72,45', 0, 100, 2, 'Skala 0 sampai 100.'),
                        Grid::make(['default' => 1, 'md' => 3])
                            ->columnSpanFull()
                            ->schema([
                                self::decimalScoreInput('idm_iks', 'Indeks Ketahanan Sosial', '0,8120', 0, 1, 4, 'Skala 0 sampai 1.'),
                                self::decimalScoreInput('idm_ike', 'Indeks Ketahanan Ekonomi', '0,7450', 0, 1, 4, 'Skala 0 sampai 1.'),
                                self::decimalScoreInput('idm_ikl', 'Indeks Ketahanan Lingkungan', '0,7992', 0, 1, 4, 'Skala 0 sampai 1.'),
                            ]),
                    ]),
            ]);
    }

    /**
     * Membuat input skor desimal yang mendukung pemisah koma maupun titik.
     */
    private static function decimalScoreInput(
        string $name,
        string $label,
        string $placeholder,
        float $min,
        float $max,
        int $decimals,
        string $helperText,
    ): TextInput {
        return TextInput::make($name)
            ->label($label)
            ->inputMode('decimal')
            ->placeholder($placeholder)
            ->helperText($helperText)
            ->formatStateUsing(fn ($state): ?string => filled($state) ? number_format((float) $state, $decimals, ',', '') : null)
            ->dehydrateStateUsing(fn ($state): ?float => filled($state) ? (float) str_replace(',', '.', trim((string) $state)) : null)
            ->rule(static function () use ($label, $min, $max): Closure {
                return static function (string $attribute, $value, Closure $fail) use ($label, $min, $max): void {
                    if ($value === null || $value === '') {
                        return;
                    }

                    $normalized = str_replace(',', '.', trim((string) $value));
                    if (! is_numeric($normalized)) {
                        $fail("{$label} harus berupa angka desimal yang valid.");

                        return;
                    }

                    $number = (float) $normalized;
                    if ($number < $min || $number > $max) {
                        $fail("{$label} harus bernilai antara {$min} sampai {$max}.");
                    }
                };
            });
    }
}
