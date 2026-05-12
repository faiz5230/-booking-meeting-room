<?php

namespace App\Filament\Resources\Bookings\Schemas;

use App\Enums\StatusBooking;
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
                Section::make('Detail Booking')
                    ->schema([
                        TextInput::make('kode_booking')
                            ->label('Kode Booking')
                            ->disabled()
                            ->dehydrated(false)
                            ->placeholder('Auto-generate saat disimpan'),
                        Select::make('status')
                            ->label('Status')
                            ->options(StatusBooking::class)
                            ->default('pending')
                            ->required()
                            ->native(false),
                        TextInput::make('judul')
                            ->label('Judul Meeting')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull()
                            ->placeholder('Contoh: Sync Mingguan Tim IT'),
                        Textarea::make('deskripsi')
                            ->label('Deskripsi / Agenda')
                            ->rows(3)
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                Section::make('Pemesan & Ruangan')
                    ->schema([
                        Select::make('user_id')
                            ->label('Pemesan')
                            ->relationship('user', 'name')
                            ->searchable()
                            ->preload()
                            ->required(),
                        Select::make('departemen_id')
                            ->label('Departemen')
                            ->relationship('departemen', 'nama')
                            ->searchable()
                            ->preload(),
                        Select::make('ruangan_id')
                            ->label('Ruangan')
                            ->relationship('ruangan', 'nama', fn ($query) => $query->where('status', 'aktif'))
                            ->searchable()
                            ->preload()
                            ->required(),
                        TextInput::make('jumlah_peserta')
                            ->label('Jumlah Peserta')
                            ->numeric()
                            ->required()
                            ->minValue(1)
                            ->suffix('orang'),
                    ])
                    ->columns(2),

                Section::make('Waktu Booking')
                    ->schema([
                        DateTimePicker::make('mulai')
                            ->label('Waktu Mulai')
                            ->required()
                            ->native(false)
                            ->seconds(false)
                            ->minutesStep(15)
                            ->displayFormat('d M Y, H:i'),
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

                Section::make('Approval & Catatan')
                    ->schema([
                        Select::make('disetujui_oleh')
                            ->label('Disetujui Oleh')
                            ->relationship('approver', 'name')
                            ->searchable()
                            ->preload(),
                        DateTimePicker::make('disetujui_pada')
                            ->label('Disetujui Pada')
                            ->native(false),
                        Textarea::make('catatan_admin')
                            ->label('Catatan Admin')
                            ->rows(2)
                            ->columnSpanFull()
                            ->placeholder('Alasan reject / catatan tambahan'),
                    ])
                    ->columns(2)
                    ->collapsed(),
            ]);
    }
}
