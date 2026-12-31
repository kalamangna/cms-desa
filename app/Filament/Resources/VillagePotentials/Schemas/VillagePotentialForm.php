<?php

namespace App\Filament\Resources\VillagePotentials\Schemas;

use App\Models\VillagePotential;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class VillagePotentialForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Potensi Desa')
                    ->schema([
                        Grid::make(['default' => 1, 'md' => 2])
                            ->schema([
                                TextInput::make('title')->label('Judul Potensi')
                                    ->placeholder('Wisata Alam Air Terjun')
                                    ->required()
                                    ->maxLength(255),
                                Select::make('category')->label('Kategori')
                                    ->placeholder('Pilih Kategori')
                                    ->options(VillagePotential::CATEGORIES)
                                    ->required(),
                            ])
                            ->columnSpanFull(),
                        RichEditor::make('description')->label('Deskripsi')
                            ->placeholder('Uraikan keunggulan dan daya tarik potensi desa ini...')
                            ->required()
                            ->columnSpanFull(),
                        FileUpload::make('image')->label('Foto Pendukung')
                            ->helperText('Unggah foto format JPG, PNG, atau WebP. Maksimal 2 MB.')
                            ->disk('public')
                            ->image()
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                            ->validationMessages([
                                'mimetypes' => 'Foto pendukung harus berformat JPG, PNG, atau WebP.',
                            ])
                            ->imageResizeTargetWidth(1000)
                            ->maxSize(2048)
                            ->nullable()
                            ->directory('potentials')
                            ->columnSpanFull(),
                    ])
                    ->columnSpanFull(),
            ]);
    }
}
