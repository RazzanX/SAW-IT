<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BarangMasuk extends Model
{
    protected $fillable = [
        'lahan_id',
        'gudang_id',
        'user_id',
        'nama_barang',
        'jumlah_kg',
        'tanggal',
        'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'jumlah_kg' => 'decimal:2',
            'tanggal' => 'date',
        ];
    }

    public function lahan()
    {
        return $this->belongsTo(Lahan::class);
    }

    public function gudang()
    {
        return $this->belongsTo(Gudang::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
