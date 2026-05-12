<?php

namespace App\Filament\Resources\Fasilitas\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class FasilitasForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Fasilitas')
                    ->schema([
                        TextInput::make('nama')
                            ->label('Nama Fasilitas')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('Contoh: Proyektor'),
                        TextInput::make('icon')
                            ->label('Icon Heroicon')
                            ->maxLength(255)
                            ->placeholder('heroicon-o-presentation-chart-bar')
                            ->helperText('Format: heroicon-o-{nama-icon}. Lihat https://heroicons.com'),
                        Textarea::make('deskripsi')
                            ->label('Deskripsi')
                            ->rows(3)
                            ->columnSpanFull(),
                    ])
                    ->columns(2),
            ]);
    }
}
