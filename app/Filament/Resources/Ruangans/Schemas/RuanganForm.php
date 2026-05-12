<?php

namespace App\Filament\Resources\Ruangans\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class RuanganForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Dasar')
                    ->schema([
                        TextInput::make('nama')
                            ->label('Nama Ruangan')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('Contoh: Ruang Garuda'),
                        TextInput::make('kode')
                            ->label('Kode Ruangan')
                            ->required()
                            ->maxLength(20)
                            ->unique(ignoreRecord: true)
                            ->placeholder('GRD-01'),
                        TextInput::make('lokasi')
                            ->label('Lokasi')
                            ->required()
                            ->placeholder('Lantai 3, Gedung Utama')
                            ->columnSpanFull(),
                        TextInput::make('kapasitas')
                            ->label('Kapasitas')
                            ->numeric()
                            ->required()
                            ->minValue(1)
                            ->maxValue(500)
                            ->suffix('orang'),
                        Select::make('status')
                            ->label('Status')
                            ->options([
                                'aktif' => 'Aktif',
                                'maintenance' => 'Maintenance',
                                'nonaktif' => 'Tidak Aktif',
                            ])
                            ->default('aktif')
                            ->required()
                            ->native(false),
                        Textarea::make('deskripsi')
                            ->label('Deskripsi')
                            ->rows(3)
                            ->columnSpanFull(),
                        FileUpload::make('foto')
                            ->label('Foto Ruangan')
                            ->image()
                            ->directory('ruangan')
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                Section::make('Fasilitas')
                    ->description('Pilih fasilitas yang tersedia di ruangan ini')
                    ->schema([
                        Select::make('fasilitas')
                            ->label('Daftar Fasilitas')
                            ->relationship('fasilitas', 'nama')
                            ->multiple()
                            ->searchable()
                            ->preload()
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
