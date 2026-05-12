<?php

namespace Database\Seeders;

use App\Models\Departemen;
use Illuminate\Database\Seeder;

class DepartemenSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['nama' => 'Information Technology', 'kode' => 'IT', 'deskripsi' => 'Divisi IT & Digital'],
            ['nama' => 'Human Resources', 'kode' => 'HR', 'deskripsi' => 'Sumber Daya Manusia'],
            ['nama' => 'Finance & Accounting', 'kode' => 'FIN', 'deskripsi' => 'Keuangan & Akuntansi'],
            ['nama' => 'Marketing', 'kode' => 'MKT', 'deskripsi' => 'Pemasaran & Branding'],
            ['nama' => 'Operations', 'kode' => 'OPS', 'deskripsi' => 'Operasional Harian'],
            ['nama' => 'Direksi', 'kode' => 'DIR', 'deskripsi' => 'Board of Directors'],
            ['nama' => 'General Affair', 'kode' => 'GA', 'deskripsi' => 'Urusan Umum & Logistik'],
        ];

        foreach ($data as $item) {
            Departemen::create($item);
        }
    }
}
