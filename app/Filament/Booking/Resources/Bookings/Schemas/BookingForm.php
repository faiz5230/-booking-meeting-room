<?php

namespace App\Filament\Booking\Resources\Bookings\Schemas;

use App\Models\Ruangan;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class BookingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Detail Meeting')
                    ->description('Isi informasi meeting Anda')
                    ->schema([
                        TextInput::make('judul')
                            ->label('Judul Meeting')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('Contoh: Sync Mingguan Tim IT')
                            ->columnSpanFull(),
                        Textarea::make('deskripsi')
                            ->label('Agenda / Deskripsi')
                            ->rows(3)
                            ->placeholder('Topik yang akan dibahas')
                            ->columnSpanFull(),
                        TextInput::make('jumlah_peserta')
                            ->label('Jumlah Peserta')
                            ->numeric()
                            ->required()
                            ->minValue(1)
                            ->suffix('orang'),
                    ])
                    ->columns(2),

                Section::make('Pilih Ruangan')
                    ->description('Pilih ruangan yang sesuai dengan jumlah peserta dan kebutuhan')
                    ->schema([
                        Select::make('ruangan_id')
                            ->label('Ruangan')
                            ->options(function () {
                                return Ruangan::where('status', 'aktif')
                                    ->get()
                                    ->mapWithKeys(fn ($r) => [
                                        $r->id => "{$r->nama} • {$r->lokasi} • Kapasitas {$r->kapasitas} orang"
                                    ]);
                            })
                            ->searchable()
                            ->required()
                            ->columnSpanFull()
                            ->helperText('Pilih ruangan yang aktif. Kapasitas tertera di setiap pilihan.'),
                    ]),

                Section::make('Waktu Meeting')
                    ->description('Pilih jam mulai dan selesai. Sistem akan validasi konflik booking.')
                    ->schema([
                        DateTimePicker::make('mulai')
                            ->label('Waktu Mulai')
                            ->required()
                            ->native(false)
                            ->seconds(false)
                            ->minutesStep(15)
                            ->displayFormat('d M Y, H:i')
                            ->minDate(now())
                            ->reactive(),
                        DateTimePicker::make('selesai')
                            ->label('Waktu Selesai')
                            ->required()
                            ->native(false)
                            ->seconds(false)
                            ->minutesStep(15)
                            ->displayFormat('d M Y, H:i')
                            ->after('mulai'),
                    ])
                    ->columns(2),
            ]);
    }
}
