<?php

namespace App\Filament\Resources\BudgetRealizations\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\RawJs;

class BudgetRealizationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Realisasi Anggaran')
                    ->schema([
                        TextInput::make('title')->label('Judul Uraian')
                            ->placeholder('Dana Desa atau Pembangunan Jalan Tani')
                            ->helperText('Pos penerimaan atau pengeluaran APBDes.')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),
                        Grid::make(2)
                            ->schema([
                                Select::make('budget_category_id')->label('Kategori Anggaran')
                                    ->placeholder('Pilih Kategori')
                                    ->helperText('Kategori APBDes untuk pos anggaran ini.')
                                    ->relationship('category', 'name')
                                    ->required()
                                    ->searchable()
                                    ->preload(),
                                TextInput::make('year')->label('Tahun')
                                    ->placeholder('2026')
                                    ->helperText('Tahun anggaran penetapan APBDes.')
                                    ->numeric()
                                    ->integer()
                                    ->minValue(2000)
                                    ->maxValue(2100)
                                    ->default(date('Y'))
                                    ->required(),
                            ])
                            ->columnSpanFull(),
                        Grid::make(2)
                            ->schema([
                                TextInput::make('budget_amount')->label('Anggaran')
                                    ->placeholder('150000000')
                                    ->helperText('Jumlah alokasi anggaran yang ditetapkan dalam Rupiah.')
                                    ->numeric()
                                    ->minValue(0)
                                    ->mask(RawJs::make('$money($input, \',\', \'.\', 0)'))
                                    ->stripCharacters('.')
                                    ->prefix('Rp')
                                    ->required(),
                                TextInput::make('realization_amount')->label('Realisasi')
                                    ->placeholder('120000000')
                                    ->helperText('Total realisasi serapan anggaran dalam Rupiah.')
                                    ->numeric()
                                    ->minValue(0)
                                    ->mask(RawJs::make('$money($input, \',\', \'.\', 0)'))
                                    ->stripCharacters('.')
                                    ->prefix('Rp')
                                    ->required(),
                            ])
                            ->columnSpanFull(),
                    ])
                    ->columnSpanFull(),
            ]);
    }
}
