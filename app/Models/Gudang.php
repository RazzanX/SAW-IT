<?php

namespace App\Models;

use App\Models\BarangMasuk;
use App\Models\BarangKeluar;
use App\Models\Pengiriman;
use App\Models\Produksi;
use Illuminate\Database\Eloquent\Model;

class Gudang extends Model
{
    protected $fillable = [
        'nama_gudang',
        'tipe',
        'subtipe',
        'kapasitas_min_kg',
        'kapasitas_max_kg',
        'stok_saat_ini_kg',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'kapasitas_min_kg' => 'decimal:2',
            'kapasitas_max_kg' => 'decimal:2',
            'stok_saat_ini_kg' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function barangMasuks()
    {
        return $this->hasMany(BarangMasuk::class);
    }

    public function barangKeluarAsal()
    {
        return $this->hasMany(BarangKeluar::class, 'gudang_asal_id');
    }

    public function barangKeluarTujuan()
    {
        return $this->hasMany(BarangKeluar::class, 'gudang_tujuan_id');
    }

    public function pengiriman()
    {
        return $this->hasMany(Pengiriman::class, 'gudang_asal_id');
    }

    public function pabrikMentah()
    {
        return $this->hasMany(Pabrik::class, 'gudang_mentah_id');
    }

    public function pabrikJadi()
    {
        return $this->hasMany(Pabrik::class, 'gudang_jadi_id');
    }

    public function getPersentaseKapasitasAttribute(): float
    {
        if ($this->kapasitas_max_kg <= 0) return 0;
        return round(($this->stok_saat_ini_kg / $this->kapasitas_max_kg) * 100, 1);
    }

    public function getTipeLabelAttribute(): string
    {
        return match($this->tipe) {
            'transit' => 'Gudang Transit',
            'bahan_mentah' => 'Gudang Bahan Mentah',
            'bahan_jadi' => 'Gudang Bahan Jadi',
            default => $this->tipe,
        };
    }

    public function getAvailableCapacityKgAttribute(): float
    {
        return max(0, $this->kapasitas_max_kg - $this->stok_saat_ini_kg);
    }

    public function recalculateStok(): void
    {
        $totalMasuk = BarangMasuk::where('gudang_id', $this->id)->sum('jumlah_kg');
        $totalKeluarSebagaiAsal = BarangKeluar::where('gudang_asal_id', $this->id)->sum('jumlah_kg');
        $totalMasukSebagaiTujuan = BarangKeluar::where('gudang_tujuan_id', $this->id)->sum('jumlah_kg');
        $totalPengirimanKeluar = Pengiriman::where('gudang_asal_id', $this->id)->sum('jumlah_kg');
        $totalProduksi = Produksi::where('gudang_jadi_id', $this->id)->sum('jumlah_kg');

        $stokBaru = ($totalMasuk + $totalMasukSebagaiTujuan + $totalProduksi) - ($totalKeluarSebagaiAsal + $totalPengirimanKeluar);

        $this->update(['stok_saat_ini_kg' => max(0, $stokBaru)]);
    }
}
