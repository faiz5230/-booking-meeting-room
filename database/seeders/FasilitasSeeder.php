<?php

namespace Database\Seeders;

use App\Models\Fasilitas;
use Illuminate\Database\Seeder;

class FasilitasSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['nama' => 'Proyektor', 'icon' => 'heroicon-o-presentation-chart-bar', 'deskripsi' => 'Proyektor HD untuk presentasi'],
            ['nama' => 'Smart TV', 'icon' => 'heroicon-o-tv', 'deskripsi' => 'TV besar untuk display materi'],
            ['nama' => 'Whiteboard', 'icon' => 'heroicon-o-pencil-square', 'deskripsi' => 'Papan tulis dengan spidol'],
            ['nama' => 'AC', 'icon' => 'heroicon-o-cloud', 'deskripsi' => 'Pendingin ruangan'],
            ['nama' => 'Video Conference', 'icon' => 'heroicon-o-video-camera', 'deskripsi' => 'Setup VC (kamera + mic)'],
            ['nama' => 'Sound System', 'icon' => 'heroicon-o-speaker-wave', 'deskripsi' => 'Speaker & microphone'],
            ['nama' => 'WiFi High Speed', 'icon' => 'heroicon-o-wifi', 'deskripsi' => 'Internet kecepatan tinggi'],
            ['nama' => 'Coffee Machine', 'icon' => 'heroicon-o-beaker', 'deskripsi' => 'Mesin kopi otomatis'],
            ['nama' => 'Flipchart', 'icon' => 'heroicon-o-document-text', 'deskripsi' => 'Papan flipchart + kertas'],
            ['nama' => 'Catering Station', 'icon' => 'heroicon-o-cake', 'deskripsi' => 'Meja untuk konsumsi'],
        ];

        foreach ($data as $item) {
            Fasilitas::create($item);
        }
    }
}
