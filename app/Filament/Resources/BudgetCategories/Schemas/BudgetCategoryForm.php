<?php

namespace App\Filament\Resources\BudgetCategories\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class BudgetCategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Kategori Anggaran')
                    ->schema([
                        TextInput::make('name')->label('Nama Kategori')
                            ->placeholder('Pendapatan, Belanja, atau Pembiayaan')
                            ->helperText('Nama kelompok utama transaksi APBDes.')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true)
                            ->columnSpanFull(),
                    ])
                    ->columnSpanFull(),
            ]);
    }
}
