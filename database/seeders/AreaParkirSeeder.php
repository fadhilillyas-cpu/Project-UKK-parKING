<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AreaParkirSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('tb_area_parkir')->insert([
            [
                'nama_area' => 'Zona A - Utama',
                'kapasitas' => 50,
                'terisi' => 0,
                'status' => 'tersedia',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_area' => 'Zona B - VIP',
                'kapasitas' => 20,
                'terisi' => 0,
                'status' => 'tersedia',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_area' => 'Zona C - Motor',
                'kapasitas' => 100,
                'terisi' => 0,
                'status' => 'tersedia',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
