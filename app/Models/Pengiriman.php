<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengiriman extends Model
{
    protected $table = 'pengiriman';

    protected $fillable = [
        'gudang_asal_id',
        'pabrik_tujuan_id',
        'user_id',
        'nama_barang',
        'jumlah_kg',
        'tanggal_kirim',
        'nama_supir',
        'status',
        'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'jumlah_kg' => 'decimal:2',
            'tanggal_kirim' => 'date',
        ];
    }

    public function gudangAsal()
    {
        return $this->belongsTo(Gudang::class, 'gudang_asal_id');
    }

    public function pabrikTujuan()
    {
        return $this->belongsTo(Pabrik::class, 'pabrik_tujuan_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'pending' => 'Menunggu',
            'dikirim' => 'Dikirim',
            'diterima' => 'Diterima',
            default => $this->status,
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'pending' => 'warning',
            'dikirim' => 'info',
            'diterima' => 'success',
            default => 'secondary',
        };
    }
}
