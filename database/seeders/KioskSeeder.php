<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Gerbang;
use App\Models\AreaParkir;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class KioskSeeder extends Seeder
{
    public function run(): void
    {
        // User SYSTEM untuk transaksi self-service background processing (Billing calculation)
        User::firstOrCreate(
            ['username' => 'SYSTEM'],
            [
                'nama_lengkap' => 'Sistem Kiosk Auto',
                'password' => Hash::make('system-no-login-' . uniqid()),
                'role' => 'admin',
                'status_aktif' => true,
            ]
        );

        // Buat gerbang default + Akun Gate-nya untuk teknisi mempermudah setup awal
        $area = AreaParkir::first();

        if ($area) {
            $gerbangs = [
                ['nama_gerbang' => 'Gate IN Motor', 'tipe' => 'masuk', 'jenis_kendaraan' => 'motor'],
                ['nama_gerbang' => 'Gate OUT Motor', 'tipe' => 'keluar', 'jenis_kendaraan' => 'motor'],
                ['nama_gerbang' => 'Gate IN Mobil', 'tipe' => 'masuk', 'jenis_kendaraan' => 'mobil'],
                ['nama_gerbang' => 'Gate OUT Mobil', 'tipe' => 'keluar', 'jenis_kendaraan' => 'mobil'],
            ];

            foreach ($gerbangs as $g) {
                $gerbang = Gerbang::firstOrCreate(
                    ['nama_gerbang' => $g['nama_gerbang']],
                    ['tipe' => $g['tipe'], 'jenis_kendaraan' => $g['jenis_kendaraan'], 'status' => 'buka', 'id_area' => $area->id_area]
                );

                // Create user login for this gate if not exists
                $username = 'gate-' . substr($g['tipe'], 0, 1) . '-' . substr($g['jenis_kendaraan'], 0, 3) . '-' . strtolower(Str::random(3));
                
                if (!User::where('id_gerbang', $gerbang->id_gerbang)->exists()) {
                    User::create([
                        'nama_lengkap' => 'Kiosk: ' . $g['nama_gerbang'],
                        'username' => $username,
                        'password' => Hash::make('password123'), // Fix password to password123 for default dev
                        'role' => 'gate',
                        'status_aktif' => 1,
                        'id_gerbang' => $gerbang->id_gerbang,
                    ]);
                }
            }
        }
    }
}
