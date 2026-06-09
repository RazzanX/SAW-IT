<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Lahan;
use App\Models\Gudang;
use App\Models\Pabrik;
use App\Models\BarangMasuk;
use App\Models\BarangKeluar;
use App\Models\Pengiriman;
use App\Models\Produksi;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // === USERS ===
        $ceo = User::create(['name' => 'Direktur Utama', 'email' => 'ceo@sawit.com', 'password' => Hash::make('password'), 'role' => 'ceo']);
        $admin = User::create(['name' => 'Administrator', 'email' => 'admin@sawit.com', 'password' => Hash::make('password'), 'role' => 'admin']);
        $karyawan = User::create(['name' => 'Budi Santoso', 'email' => 'budi@sawit.com', 'password' => Hash::make('password'), 'role' => 'karyawan']);
        $karyawan2 = User::create(['name' => 'Siti Rahayu', 'email' => 'siti@sawit.com', 'password' => Hash::make('password'), 'role' => 'karyawan']);

        // === LAHAN ===
        $lahan1 = Lahan::create(['nama_lahan' => 'Lahan Blok A', 'lokasi' => 'Kalimantan Barat', 'luas_hektar' => 150, 'penanggung_jawab' => 'Budi Santoso']);
        $lahan2 = Lahan::create(['nama_lahan' => 'Lahan Blok B', 'lokasi' => 'Kalimantan Barat', 'luas_hektar' => 200, 'penanggung_jawab' => 'Siti Rahayu']);
        $lahan3 = Lahan::create(['nama_lahan' => 'Lahan Blok C', 'lokasi' => 'Kalimantan Timur', 'luas_hektar' => 175, 'penanggung_jawab' => 'Budi Santoso']);
        $lahan4 = Lahan::create(['nama_lahan' => 'Lahan Blok D', 'lokasi' => 'Kalimantan Timur', 'luas_hektar' => 120, 'penanggung_jawab' => 'Siti Rahayu']);

        // === GUDANG (5 gudang) ===
        $gTransit = Gudang::create(['nama_gudang' => 'Gudang Transit', 'tipe' => 'transit', 'kapasitas_min_kg' => 10000, 'kapasitas_max_kg' => 500000, 'stok_saat_ini_kg' => 45000]);
        $gMentah1 = Gudang::create(['nama_gudang' => 'Gudang Mentah 1', 'tipe' => 'bahan_mentah', 'kapasitas_min_kg' => 10000, 'kapasitas_max_kg' => 500000, 'stok_saat_ini_kg' => 120000]);
        $gMentah2 = Gudang::create(['nama_gudang' => 'Gudang Mentah 2', 'tipe' => 'bahan_mentah', 'kapasitas_min_kg' => 10000, 'kapasitas_max_kg' => 500000, 'stok_saat_ini_kg' => 95000]);
        $gJadi1 = Gudang::create(['nama_gudang' => 'Gudang Jadi - Konsumsi', 'tipe' => 'bahan_jadi', 'subtipe' => 'konsumsi', 'kapasitas_min_kg' => 10000, 'kapasitas_max_kg' => 500000, 'stok_saat_ini_kg' => 75000]);
        $gJadi2 = Gudang::create(['nama_gudang' => 'Gudang Jadi - Industri', 'tipe' => 'bahan_jadi', 'subtipe' => 'industri', 'kapasitas_min_kg' => 10000, 'kapasitas_max_kg' => 500000, 'stok_saat_ini_kg' => 60000]);

        // === PABRIK ===
        $pabrik1 = Pabrik::create(['nama_pabrik' => 'Pabrik 1', 'lokasi' => 'Kalimantan Barat', 'gudang_mentah_id' => $gMentah1->id, 'gudang_jadi_id' => $gJadi1->id]);
        $pabrik2 = Pabrik::create(['nama_pabrik' => 'Pabrik 2', 'lokasi' => 'Kalimantan Timur', 'gudang_mentah_id' => $gMentah2->id, 'gudang_jadi_id' => $gJadi2->id]);
    }
}
