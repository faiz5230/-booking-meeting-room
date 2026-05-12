<?php

namespace App\Filament\Resources\Users\Tables;

use App\Models\User;
use App\Notifications\UserAccountApproved;
use App\Notifications\UserAccountRejected;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class UsersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Nama')
                    ->searchable()
                    ->weight('semibold'),
                TextColumn::make('email')
                    ->label('Email')
                    ->searchable()
                    ->copyable(),
                TextColumn::make('departemen.nama')
                    ->label('Departemen')
                    ->badge()
                    ->color('gray'),
                TextColumn::make('nip')
                    ->label('NIP')
                    ->toggleable(),
                TextColumn::make('jabatan')
                    ->label('Jabatan')
                    ->toggleable(),
                IconColumn::make('email_verified_at')
                    ->label('Email Verified')
                    ->boolean()
                    ->trueIcon('heroicon-o-check-badge')
                    ->falseIcon('heroicon-o-x-circle')
                    ->trueColor('success')
                    ->falseColor('warning'),
                TextColumn::make('status_akun')
                    ->label('Status Akun')
                    ->badge()
                    ->state(fn (User $record): string => $record->getStatusAkun())
                    ->color(fn (string $state): string => match ($state) {
                        'active' => 'success',
                        'pending_verification' => 'warning',
                        'pending_approval' => 'info',
                        'rejected' => 'danger',
                        'inactive' => 'gray',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'active' => 'Aktif',
                        'pending_verification' => 'Tunggu Verifikasi',
                        'pending_approval' => 'Tunggu Approval',
                        'rejected' => 'Ditolak',
                        'inactive' => 'Nonaktif',
                        default => $state,
                    }),
                TextColumn::make('created_at')
                    ->label('Daftar')
                    ->dateTime('d M Y, H:i')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status_akun')
                    ->label('Status Akun')
                    ->options([
                        'active' => 'Aktif',
                        'pending_verification' => 'Tunggu Verifikasi Email',
                        'pending_approval' => 'Tunggu Approval',
                        'rejected' => 'Ditolak',
                    ])
                    ->query(function ($query, array $data) {
                        $value = $data['value'] ?? null;
                        return match ($value) {
                            'active' => $query->whereNotNull('email_verified_at')->whereNotNull('approved_at')->where('aktif', true),
                            'pending_verification' => $query->whereNull('email_verified_at')->whereNull('rejected_at'),
                            'pending_approval' => $query->whereNotNull('email_verified_at')->whereNull('approved_at')->whereNull('rejected_at'),
                            'rejected' => $query->whereNotNull('rejected_at'),
                            default => $query,
                        };
                    }),
                SelectFilter::make('departemen_id')
                    ->label('Departemen')
                    ->relationship('departemen', 'nama')
                    ->searchable()
                    ->preload(),
            ])
            ->recordActions([
                Action::make('approve')
                    ->label('Approve')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn (User $record): bool =>
                        $record->email_verified_at !== null &&
                        $record->approved_at === null &&
                        $record->rejected_at === null
                    )
                    ->requiresConfirmation()
                    ->modalHeading('Approve User?')
                    ->modalDescription('User akan dapat login dan mulai booking ruangan.')
                    ->action(function (User $record) {
                        $record->update([
                            'aktif' => true,
                            'approved_by' => auth()->id(),
                            'approved_at' => now(),
                        ]);

                        $record->notify(new UserAccountApproved());

                        Notification::make()
                            ->title('User berhasil di-approve')
                            ->body('Email notifikasi telah dikirim ke ' . $record->email)
                            ->success()
                            ->send();
                    }),

                Action::make('reject')
                    ->label('Reject')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->visible(fn (User $record): bool =>
                        $record->approved_at === null &&
                        $record->rejected_at === null
                    )
                    ->schema([
                        Textarea::make('reason')
                            ->label('Alasan Penolakan')
                            ->required()
                            ->rows(3)
                            ->placeholder('Misal: Bukan karyawan kantor, email tidak valid, dll'),
                    ])
                    ->action(function (User $record, array $data) {
                        $record->update([
                            'aktif' => false,
                            'rejected_at' => now(),
                            'rejection_reason' => $data['reason'],
                        ]);

                        $record->notify(new UserAccountRejected($data['reason']));

                        Notification::make()
                            ->title('User ditolak')
                            ->body('Email notifikasi telah dikirim ke ' . $record->email)
                            ->warning()
                            ->send();
                    }),

                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }
}
