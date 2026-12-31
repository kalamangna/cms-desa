<?php

namespace App\Filament\Resources\Dusuns\Schemas;

use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class DusunForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Dusun')
                    ->schema([
                        TextInput::make('name')
                            ->label('Nama Dusun')
                            ->placeholder('Dusun Selatan')
                            ->helperText('Tulis nama tanpa kata "Dusun".')
                            ->required()
                            ->unique(ignoreRecord: true),
                        TextInput::make('head_name')
                            ->label('Nama Kepala Dusun')
                            ->placeholder('Andi Amran')
                            ->helperText('Tampil otomatis di daftar dan bagan Aparatur Desa.'),
                        TextInput::make('head_phone')
                            ->label('Kontak Dinas Kepala Dusun')
                            ->placeholder('081234567890')
                            ->tel()
                            ->maxLength(30),
                        Toggle::make('show_public_contacts')
                            ->label('Tampilkan Kontak di Halaman Publik')
                            ->helperText('Aktifkan agar kontak Kepala Dusun dan pengurus RW atau RT tampil di halaman profil.')
                            ->default(true),
                        TextInput::make('total_rt')
                            ->label('Jumlah RT')
                            ->placeholder('4')
                            ->numeric()
                            ->default(0)
                            ->required(),
                        TextInput::make('total_rw')
                            ->label('Jumlah RW')
                            ->placeholder('2')
                            ->numeric()
                            ->default(0)
                            ->required(),
                    ])
                    ->columns(['default' => 1, 'md' => 2])
                    ->columnSpanFull(),

                Section::make('Pengurus RW dan RT')
                    ->description('Daftar ketua RW dan RT untuk direktori warga.')
                    ->schema([
                        Repeater::make('rt_rw_directory')
                            ->label('Daftar Pengurus RW dan RT')
                            ->schema([
                                TextInput::make('role')
                                    ->label('Jabatan Wilayah')
                                    ->placeholder('Ketua RW 01 atau Ketua RT 001 RW 01')
                                    ->required()
                                    ->maxLength(100),
                                TextInput::make('name')
                                    ->label('Nama Pengurus')
                                    ->placeholder('Muh. Yusuf')
                                    ->required()
                                    ->maxLength(120),
                                TextInput::make('phone')
                                    ->label('Kontak Dinas')
                                    ->placeholder('081234567890')
                                    ->tel()
                                    ->maxLength(30),
                            ])
                            ->columns(['default' => 1, 'md' => 3])
                            ->addActionLabel('Tambah Pengurus')
                            ->defaultItems(0)
                            ->collapsible(),
                    ])
                    ->columns(1)
                    ->columnSpanFull(),

                Section::make('Peta Spasial Batas Wilayah')
                    ->description('Tempel batas wilayah dusun dalam format GeoJSON.')
                    ->schema([
                        Textarea::make('geojson')
                            ->label('Data GeoJSON Poligon')
                            ->placeholder('{"type": "Feature", "geometry": {"type": "Polygon", "coordinates": [...]}}')
                            ->rows(6)
                            ->nullable(),
                    ])
                    ->columns(1)
                    ->columnSpanFull(),
            ])
            ->columns(1);
    }
}
