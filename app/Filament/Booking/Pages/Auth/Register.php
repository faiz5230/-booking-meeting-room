<?php

namespace App\Filament\Booking\Pages\Auth;

use App\Models\Departemen;
use App\Models\User;
use App\Notifications\EmailVerificationNotification;
use App\Notifications\AdminNewUserPending;
use Filament\Auth\Pages\Register as BaseRegister;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Model;

class Register extends BaseRegister
{
    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                $this->getNameFormComponent()
                    ->label('Nama Lengkap'),
                $this->getEmailFormComponent()
                    ->rules(['email:rfc'])
                    ->helperText('Gunakan email aktif Anda. Link verifikasi akan dikirim ke email ini.'),
                Select::make('departemen_id')
                    ->label('Departemen')
                    ->options(Departemen::where('aktif', true)->pluck('nama', 'id'))
                    ->searchable()
                    ->required(),
                TextInput::make('nip')
                    ->label('NIP / ID Karyawan')
                    ->maxLength(30),
                TextInput::make('jabatan')
                    ->label('Jabatan')
                    ->maxLength(100),
                TextInput::make('telepon')
                    ->label('No. Telepon')
                    ->tel()
                    ->maxLength(20),
                $this->getPasswordFormComponent()
                    ->label('Kata Sandi'),
                $this->getPasswordConfirmationFormComponent()
                    ->label('Konfirmasi Kata Sandi'),
            ]);
    }

    protected function getUserModel(): string
    {
        return User::class;
    }

    /**
     * Override: jangan auto-login. Set status user pending.
     */
    protected function handleRegistration(array $data): Model
    {
        // Set status: BELUM aktif, BELUM verified, BELUM approved
        $data['aktif'] = false;
        $data['email_verified_at'] = null;
        $data['approved_at'] = null;

        $user = User::create($data);

        // Kirim email verifikasi ke user
        $user->notify(new EmailVerificationNotification($user));

        // Kirim notifikasi ke semua super admin
        $superAdmins = User::role('super_admin')->get();
        foreach ($superAdmins as $admin) {
            $admin->notify(new AdminNewUserPending($user));
        }

        return $user;
    }

    /**
     * Setelah register: jangan login, tampilkan pesan di session lalu redirect.
     */
    protected function getRedirectUrl(): string
    {
        // Notification yang akan tampil di halaman login
        Notification::make()
            ->title('Pendaftaran Berhasil!')
            ->body('Silakan cek email Anda untuk verifikasi. Setelah verifikasi, akun Anda akan direview oleh admin.')
            ->success()
            ->persistent()
            ->send();

        // Logout supaya tidak auto-login
        auth()->guard('web')->logout();

        return filament()->getLoginUrl();
    }
}
