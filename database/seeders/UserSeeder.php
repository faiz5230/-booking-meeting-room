<?php

namespace Database\Seeders;

use App\Models\Departemen;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Pastikan admin pertama ter-update dengan data lengkap
        $admin = User::where('email', 'admin@kantor.com')->first();
        if ($admin) {
            $admin->update([
                'departemen_id' => Departemen::where('kode', 'IT')->value('id'),
                'nip' => 'EMP-0001',
                'jabatan' => 'IT Manager',
                'telepon' => '081234567890',
                'aktif' => true,
            ]);
        }

        // Karyawan dummy
        $karyawan = [
            [
                'name' => 'Budi Santoso',
                'email' => 'budi.santoso@kantor.com',
                'departemen_kode' => 'HR',
                'nip' => 'EMP-0002',
                'jabatan' => 'HR Manager',
                'telepon' => '081234567891',
            ],
            [
                'name' => 'Siti Nurhaliza',
                'email' => 'siti.nurhaliza@kantor.com',
                'departemen_kode' => 'FIN',
                'nip' => 'EMP-0003',
                'jabatan' => 'Finance Director',
                'telepon' => '081234567892',
            ],
            [
                'name' => 'Ahmad Wijaya',
                'email' => 'ahmad.wijaya@kantor.com',
                'departemen_kode' => 'MKT',
                'nip' => 'EMP-0004',
                'jabatan' => 'Marketing Lead',
                'telepon' => '081234567893',
            ],
            [
                'name' => 'Dewi Lestari',
                'email' => 'dewi.lestari@kantor.com',
                'departemen_kode' => 'OPS',
                'nip' => 'EMP-0005',
                'jabatan' => 'Operations Supervisor',
                'telepon' => '081234567894',
            ],
            [
                'name' => 'Rudi Hartono',
                'email' => 'rudi.hartono@kantor.com',
                'departemen_kode' => 'IT',
                'nip' => 'EMP-0006',
                'jabatan' => 'Senior Developer',
                'telepon' => '081234567895',
            ],
        ];

        foreach ($karyawan as $data) {
            $departemen = Departemen::where('kode', $data['departemen_kode'])->first();
            User::updateOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'password' => Hash::make('password123'),
                    'departemen_id' => $departemen?->id,
                    'nip' => $data['nip'],
                    'jabatan' => $data['jabatan'],
                    'telepon' => $data['telepon'],
                    'aktif' => true,
                    'email_verified_at' => now(),
                ]
            );
        }
    }
}
