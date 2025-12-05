<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;
use App\Models\barang; 
class produkTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
      // 🔹 Kosongkan tabel barangs dulu
        DB::table('barangs')->truncate();

        // 🔹 Insert data baru pakai Eloquent (otomatis isi created_at & updated_at)
        Barang::create([
            'nama' => 'Piring',
            'qty' => 12,
            'harga_beli' => 50000,
            'harga_jual' => 540000,
            'id_kategori' => 1,
        ]);

        Barang::create([
            'nama' => 'Sendok',
            'qty' => 22,
            'harga_beli' => 40000,
            'harga_jual' => 450000,
            'id_kategori' => 1,
        ]);
    }
}