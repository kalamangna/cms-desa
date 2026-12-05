<?php

namespace App\Filament\Resources\Officials\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class OfficialForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Aparatur Desa')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('name')->label('Nama Lengkap')
                                    ->placeholder('Andi Muhammad S.Pd')
                                    ->helperText('Nama lengkap aparatur beserta gelar resmi.')
                                    ->required(),
                                TextInput::make('position')->label('Jabatan')
                                    ->placeholder('Kepala Desa')
                                    ->helperText('Nama jabatan resmi dalam struktur desa.')
                                    ->required(),
                            ])
                            ->columnSpanFull(),
                        Select::make('parent_id')
                            ->label('Atasan Langsung')
                            ->placeholder('Pilih Atasan Langsung')
                            ->helperText('Atasan langsung dalam bagan struktur organisasi.')
                            ->relationship('parent', 'name')
                            ->getOptionLabelFromRecordUsing(fn ($record) => "{$record->name} ({$record->position})")
                            ->searchable()
                            ->preload()
                            ->nullable()
                            ->columnSpanFull(),
                        Grid::make(2)
                            ->schema([
                                Select::make('level')
                                    ->label('Tingkat Jabatan')
                                    ->placeholder('Pilih Tingkat Jabatan')
                                    ->helperText('Tingkat hierarki jabatan dalam struktur organisasi.')
                                    ->options([
                                        1 => 'Tingkat 1 - Kepala Desa',
                                        2 => 'Tingkat 2 - Sekretaris Desa',
                                        3 => 'Tingkat 3 - Kasi, Kaur, atau Kabag',
                                        4 => 'Tingkat 4 - Kepala Dusun',
                                        5 => 'Tingkat 5 - Staf Seksi, Staf Urusan, atau Pendukung',
                                    ])
                                    ->default(4)
                                    ->required(),
                                TextInput::make('order')
                                    ->label('Urutan Tampilan')
                                    ->placeholder('1')
                                    ->helperText('Nomor urut pada bagan struktur.')
                                    ->numeric()
                                    ->default(0)
                                    ->required(),
                            ])
                            ->columnSpanFull(),
                        FileUpload::make('photo')->label('Foto')
                            ->helperText('Unggah pasfoto resmi aparatur. Maksimal 2 MB.')
                            ->disk('public')
                            ->image()
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                            ->imageResizeTargetWidth(500)
                            ->maxSize(2048)
                            ->nullable()
                            ->directory('officials')
                            ->columnSpanFull(),
                    ])
                    ->columnSpanFull(),
            ]);
    }
}
