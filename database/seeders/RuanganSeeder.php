<?php

namespace Database\Seeders;

use App\Models\Fasilitas;
use App\Models\Ruangan;
use Illuminate\Database\Seeder;

class RuanganSeeder extends Seeder
{
    public function run(): void
    {
        $ruangans = [
            [
                'data' => [
                    'nama' => 'Ruang Garuda',
                    'kode' => 'GRD-01',
                    'lokasi' => 'Lantai 3, Gedung Utama',
                    'kapasitas' => 20,
                    'deskripsi' => 'Ruang meeting besar untuk presentasi & rapat divisi. Layout U-shape, cocok untuk diskusi interaktif.',
                    'status' => 'aktif',
                ],
                'fasilitas' => [
                    'Proyektor' => 1,
                    'Smart TV' => 1,
                    'Whiteboard' => 2,
                    'AC' => 2,
                    'Video Conference' => 1,
                    'Sound System' => 1,
                    'WiFi High Speed' => 1,
                ],
            ],
            [
                'data' => [
                    'nama' => 'Ruang Cendrawasih',
                    'kode' => 'CDR-01',
                    'lokasi' => 'Lantai 3, Gedung Utama',
                    'kapasitas' => 8,
                    'deskripsi' => 'Ruang meeting kecil untuk diskusi tim. Cozy & focused environment.',
                    'status' => 'aktif',
                ],
                'fasilitas' => [
                    'Smart TV' => 1,
                    'Whiteboard' => 1,
                    'AC' => 1,
                    'WiFi High Speed' => 1,
                ],
            ],
            [
                'data' => [
                    'nama' => 'Boardroom Direksi',
                    'kode' => 'BRD-01',
                    'lokasi' => 'Lantai 5, Gedung Utama',
                    'kapasitas' => 12,
                    'deskripsi' => 'Ruang rapat eksekutif premium. Booking memerlukan approval khusus dari Sekretaris Direksi.',
                    'status' => 'aktif',
                ],
                'fasilitas' => [
                    'Smart TV' => 2,
                    'Video Conference' => 1,
                    'Sound System' => 1,
                    'AC' => 2,
                    'WiFi High Speed' => 1,
                    'Coffee Machine' => 1,
                    'Catering Station' => 1,
                ],
            ],
            [
                'data' => [
                    'nama' => 'Training Room A',
                    'kode' => 'TRN-01',
                    'lokasi' => 'Lantai 2, Gedung B',
                    'kapasitas' => 30,
                    'deskripsi' => 'Ruang training & workshop. Layout classroom-style dengan meja peserta.',
                    'status' => 'aktif',
                ],
                'fasilitas' => [
                    'Proyektor' => 1,
                    'Whiteboard' => 1,
                    'Flipchart' => 2,
                    'Sound System' => 1,
                    'AC' => 2,
                    'WiFi High Speed' => 1,
                ],
            ],
            [
                'data' => [
                    'nama' => 'Ruang Kolaborasi',
                    'kode' => 'KOL-01',
                    'lokasi' => 'Lantai 2, Gedung Utama',
                    'kapasitas' => 6,
                    'deskripsi' => 'Ruang santai untuk brainstorming & casual meeting. Furniture beanbag.',
                    'status' => 'aktif',
                ],
                'fasilitas' => [
                    'Smart TV' => 1,
                    'Whiteboard' => 1,
                    'AC' => 1,
                    'WiFi High Speed' => 1,
                    'Coffee Machine' => 1,
                ],
            ],
            [
                'data' => [
                    'nama' => 'Ruang Merdeka',
                    'kode' => 'MRD-01',
                    'lokasi' => 'Lantai 4, Gedung Utama',
                    'kapasitas' => 15,
                    'deskripsi' => 'Ruang meeting medium serbaguna. Cocok untuk rapat tim besar.',
                    'status' => 'maintenance',
                ],
                'fasilitas' => [
                    'Proyektor' => 1,
                    'Whiteboard' => 1,
                    'AC' => 1,
                    'WiFi High Speed' => 1,
                ],
            ],
        ];

        foreach ($ruangans as $item) {
            $ruangan = Ruangan::create($item['data']);

            // Attach fasilitas dengan jumlah (pivot data)
            foreach ($item['fasilitas'] as $namaFasilitas => $jumlah) {
                $fasilitas = Fasilitas::where('nama', $namaFasilitas)->first();
                if ($fasilitas) {
                    $ruangan->fasilitas()->attach($fasilitas->id, ['jumlah' => $jumlah]);
                }
            }
        }
    }
}
