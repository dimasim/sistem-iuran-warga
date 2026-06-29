<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seed Warga
        $john = \App\Models\Warga::create([
            'id' => 1,
            'nama' => 'John Doe',
            'alamat' => 'Jl. Mawar No. 10',
            'created_at' => '2024-05-27 10:00:00',
            'updated_at' => '2024-05-27 10:00:00',
        ]);

        $jane = \App\Models\Warga::create([
            'id' => 2,
            'nama' => 'Jane Smith',
            'alamat' => 'Jl. Melati No. 5',
            'created_at' => '2024-05-27 10:00:00',
            'updated_at' => '2024-05-27 10:00:00',
        ]);

        // Seed Iuran
        \App\Models\Iuran::create([
            'id' => 1,
            'id_warga' => 1,
            'bulan' => '2024-01-01',
            'jumlah_iuran' => 50000,
            'status' => 'pending',
        ]);

        \App\Models\Iuran::create([
            'id' => 2,
            'id_warga' => 1,
            'bulan' => '2024-02-01',
            'jumlah_iuran' => 50000,
            'status' => 'pending',
        ]);

        \App\Models\Iuran::create([
            'id' => 3,
            'id_warga' => 1,
            'bulan' => '2024-03-01',
            'jumlah_iuran' => 50000,
            'status' => 'selesai',
        ]);

        \App\Models\Iuran::create([
            'id' => 4,
            'id_warga' => 1,
            'bulan' => '2024-04-01',
            'jumlah_iuran' => 50000,
            'status' => 'pending',
        ]);

        \App\Models\Iuran::create([
            'id' => 5,
            'id_warga' => 2,
            'bulan' => '2024-05-01',
            'jumlah_iuran' => 50000,
            'status' => 'pending',
        ]);
    }
}
