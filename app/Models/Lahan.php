<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lahan extends Model
{
    protected $fillable = [
        'nama_lahan',
        'lokasi',
        'luas_hektar',
        'penanggung_jawab',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'luas_hektar' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function barangMasuks()
    {
        return $this->hasMany(BarangMasuk::class);
    }
}
