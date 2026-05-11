<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pabrik extends Model
{
    protected $fillable = [
        'nama_pabrik',
        'lokasi',
        'gudang_mentah_id',
        'gudang_jadi_id',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function gudangMentah()
    {
        return $this->belongsTo(Gudang::class, 'gudang_mentah_id');
    }

    public function gudangJadi()
    {
        return $this->belongsTo(Gudang::class, 'gudang_jadi_id');
    }

    public function pengiriman()
    {
        return $this->hasMany(Pengiriman::class, 'pabrik_tujuan_id');
    }

    public function produksis()
    {
        return $this->hasMany(Produksi::class);
    }
}
