<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Ruangan;
use App\Models\User;
use Illuminate\Database\Seeder;

class BookingSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'admin@kantor.com')->first();
        $budi = User::where('email', 'budi.santoso@kantor.com')->first();
        $siti = User::where('email', 'siti.nurhaliza@kantor.com')->first();
        $ahmad = User::where('email', 'ahmad.wijaya@kantor.com')->first();
        $rudi = User::where('email', 'rudi.hartono@kantor.com')->first();

        $garuda = Ruangan::where('kode', 'GRD-01')->first();
        $cendrawasih = Ruangan::where('kode', 'CDR-01')->first();
        $boardroom = Ruangan::where('kode', 'BRD-01')->first();
        $training = Ruangan::where('kode', 'TRN-01')->first();
        $kolaborasi = Ruangan::where('kode', 'KOL-01')->first();

        $bookings = [
            // ===== BOOKING HARI INI =====
            [
                'user' => $budi,
                'ruangan' => $cendrawasih,
                'judul' => 'Sync Tim HR Mingguan',
                'deskripsi' => 'Review KPI & coordinate aktivitas minggu ini',
                'mulai' => now()->setTime(9, 0),
                'selesai' => now()->setTime(10, 30),
                'jumlah_peserta' => 6,
                'status' => 'disetujui',
                'disetujui_oleh' => $admin?->id,
                'disetujui_pada' => now()->subDay(),
            ],
            [
                'user' => $rudi,
                'ruangan' => $garuda,
                'judul' => 'Tech Review: Q2 Roadmap',
                'deskripsi' => 'Presentasi rencana pengembangan teknis Q2',
                'mulai' => now()->setTime(13, 0),
                'selesai' => now()->setTime(15, 0),
                'jumlah_peserta' => 15,
                'status' => 'disetujui',
                'disetujui_oleh' => $admin?->id,
                'disetujui_pada' => now()->subDays(2),
            ],

            // ===== BOOKING BESOK =====
            [
                'user' => $ahmad,
                'ruangan' => $boardroom,
                'judul' => 'Presentasi Marketing Strategy 2026',
                'deskripsi' => 'Pitch strategi marketing tahunan ke direksi',
                'mulai' => now()->addDay()->setTime(10, 0),
                'selesai' => now()->addDay()->setTime(12, 0),
                'jumlah_peserta' => 8,
                'status' => 'pending',
            ],
            [
                'user' => $siti,
                'ruangan' => $training,
                'judul' => 'Training Compliance Karyawan Baru',
                'deskripsi' => 'Onboarding training untuk 25 karyawan baru',
                'mulai' => now()->addDay()->setTime(13, 30),
                'selesai' => now()->addDay()->setTime(16, 30),
                'jumlah_peserta' => 25,
                'status' => 'disetujui',
                'disetujui_oleh' => $admin?->id,
                'disetujui_pada' => now(),
            ],

            // ===== BOOKING MINGGU INI (LUSA & SETERUSNYA) =====
            [
                'user' => $rudi,
                'ruangan' => $kolaborasi,
                'judul' => 'Brainstorming UI/UX',
                'deskripsi' => 'Sesi kreatif untuk redesign aplikasi internal',
                'mulai' => now()->addDays(2)->setTime(14, 0),
                'selesai' => now()->addDays(2)->setTime(16, 0),
                'jumlah_peserta' => 5,
                'status' => 'pending',
            ],
            [
                'user' => $budi,
                'ruangan' => $garuda,
                'judul' => 'Townhall All-Hands',
                'deskripsi' => 'Update strategis perusahaan ke seluruh karyawan',
                'mulai' => now()->addDays(3)->setTime(9, 0),
                'selesai' => now()->addDays(3)->setTime(11, 0),
                'jumlah_peserta' => 18,
                'status' => 'disetujui',
                'disetujui_oleh' => $admin?->id,
                'disetujui_pada' => now()->subDay(),
                'konsumsi' => ['snack' => true, 'kopi' => true, 'air_mineral' => true],
            ],

            // ===== BOOKING MINGGU DEPAN =====
            [
                'user' => $siti,
                'ruangan' => $boardroom,
                'judul' => 'Closing Books Q1',
                'deskripsi' => 'Finalisasi laporan keuangan Q1',
                'mulai' => now()->addWeek()->setTime(10, 0),
                'selesai' => now()->addWeek()->setTime(13, 0),
                'jumlah_peserta' => 6,
                'status' => 'pending',
            ],

            // ===== BOOKING LAMPAU (HISTORY) =====
            [
                'user' => $ahmad,
                'ruangan' => $training,
                'judul' => 'Workshop Digital Marketing',
                'deskripsi' => 'Training karyawan tentang digital marketing tools',
                'mulai' => now()->subDays(3)->setTime(13, 0),
                'selesai' => now()->subDays(3)->setTime(17, 0),
                'jumlah_peserta' => 22,
                'status' => 'selesai',
                'disetujui_oleh' => $admin?->id,
                'disetujui_pada' => now()->subDays(5),
            ],
            [
                'user' => $rudi,
                'ruangan' => $cendrawasih,
                'judul' => 'Code Review Session',
                'deskripsi' => 'Review code project booking room',
                'mulai' => now()->subDays(7)->setTime(15, 0),
                'selesai' => now()->subDays(7)->setTime(16, 30),
                'jumlah_peserta' => 4,
                'status' => 'selesai',
                'disetujui_oleh' => $admin?->id,
                'disetujui_pada' => now()->subDays(8),
            ],

            // ===== BOOKING DITOLAK (CONTOH) =====
            [
                'user' => $budi,
                'ruangan' => $boardroom,
                'judul' => 'Casual HR Catch-up',
                'deskripsi' => 'Ngobrol santai tim HR',
                'mulai' => now()->addDays(4)->setTime(11, 0),
                'selesai' => now()->addDays(4)->setTime(12, 0),
                'jumlah_peserta' => 4,
                'status' => 'ditolak',
                'disetujui_oleh' => $admin?->id,
                'disetujui_pada' => now(),
                'catatan_admin' => 'Boardroom hanya untuk meeting eksekutif. Silakan booking ruang lain.',
            ],
        ];

        foreach ($bookings as $data) {
            if (!$data['user'] || !$data['ruangan']) continue;

            Booking::create([
                'user_id' => $data['user']->id,
                'ruangan_id' => $data['ruangan']->id,
                'departemen_id' => $data['user']->departemen_id,
                'judul' => $data['judul'],
                'deskripsi' => $data['deskripsi'] ?? null,
                'mulai' => $data['mulai'],
                'selesai' => $data['selesai'],
                'jumlah_peserta' => $data['jumlah_peserta'],
                'status' => $data['status'],
                'disetujui_oleh' => $data['disetujui_oleh'] ?? null,
                'disetujui_pada' => $data['disetujui_pada'] ?? null,
                'catatan_admin' => $data['catatan_admin'] ?? null,
                'konsumsi' => $data['konsumsi'] ?? null,
            ]);
        }
    }
}
