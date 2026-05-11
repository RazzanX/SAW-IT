<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produksi extends Model
{
    protected $fillable = [
        'pabrik_id',
        'gudang_jadi_id',
        'user_id',
        'nama_produk',
        'jumlah_kg',
        'jumlah_box',
        'tanggal_produksi',
        'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'jumlah_kg' => 'decimal:2',
            'jumlah_box' => 'integer',
            'tanggal_produksi' => 'date',
        ];
    }

    public function pabrik()
    {
        return $this->belongsTo(Pabrik::class);
    }

    public function gudangJadi()
    {
        return $this->belongsTo(Gudang::class, 'gudang_jadi_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
