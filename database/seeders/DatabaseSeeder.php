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

        // === SAMPLE DATA ===
        $lahans = [$lahan1, $lahan2, $lahan3, $lahan4];
        $users = [$karyawan, $karyawan2];

        // Barang Masuk (30 entries over last 2 months)
        for ($d = 0; $d < 30; $d++) {
            $tanggal = Carbon::now()->subDays(rand(0, 60));
            BarangMasuk::create([
                'lahan_id' => $lahans[array_rand($lahans)]->id,
                'gudang_id' => $gTransit->id,
                'user_id' => $users[array_rand($users)]->id,
                'nama_barang' => 'Sawit',
                'jumlah_kg' => rand(500, 15000),
                'tanggal' => $tanggal,
                'keterangan' => 'Input data harian',
            ]);
        }

        // Barang Keluar (transit -> mentah)
        for ($d = 0; $d < 15; $d++) {
            $tujuan = rand(0, 1) ? $gMentah1 : $gMentah2;
            BarangKeluar::create([
                'gudang_asal_id' => $gTransit->id,
                'gudang_tujuan_id' => $tujuan->id,
                'user_id' => $admin->id,
                'nama_barang' => 'Sawit',
                'jumlah_kg' => rand(5000, 25000),
                'tanggal' => Carbon::now()->subDays(rand(0, 45)),
            ]);
        }

        // Pengiriman
        foreach ([[$gMentah1, $pabrik1], [$gMentah2, $pabrik2]] as [$gudang, $pabrik]) {
            for ($d = 0; $d < 8; $d++) {
                Pengiriman::create([
                    'gudang_asal_id' => $gudang->id,
                    'pabrik_tujuan_id' => $pabrik->id,
                    'user_id' => $admin->id,
                    'nama_barang' => 'Sawit',
                    'jumlah_kg' => 50000,
                    'tanggal_kirim' => Carbon::now()->subDays(rand(0, 30)),
                    'nama_supir' => ['Agus', 'Dedi', 'Eko', 'Fajar'][rand(0, 3)],
                    'status' => ['pending', 'dikirim', 'diterima'][rand(0, 2)],
                ]);
            }
        }

        // Produksi
        foreach ([[$pabrik1, $gJadi1, 'CPO'], [$pabrik2, $gJadi2, 'PKO']] as [$pabrik, $gudang, $produk]) {
            for ($d = 0; $d < 6; $d++) {
                Produksi::create([
                    'pabrik_id' => $pabrik->id,
                    'gudang_jadi_id' => $gudang->id,
                    'user_id' => $admin->id,
                    'nama_produk' => $produk,
                    'jumlah_kg' => rand(10000, 40000),
                    'jumlah_box' => rand(50, 200),
                    'tanggal_produksi' => Carbon::now()->subDays(rand(0, 30)),
                ]);
            }
        }
    }
}
