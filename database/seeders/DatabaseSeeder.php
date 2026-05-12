<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            DepartemenSeeder::class,
            FasilitasSeeder::class,
            RuanganSeeder::class,
            UserSeeder::class,
            BookingSeeder::class,
        ]);
    }
}
