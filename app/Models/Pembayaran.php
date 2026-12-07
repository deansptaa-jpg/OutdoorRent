<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    use HasFactory;

    protected $table = 'pembayarans';

    protected $fillable = [
        'penyewaan_id',
        'access_token',
        'jumlah_bayar',
        'metode_pembayaran',
        'bukti_pembayaran',
        'tanggal_bayar',
        'status',
        'catatan_admin',
        'diverifikasi_at',
    ];

    protected $casts = [
        'jumlah_bayar' => 'decimal:2',
        'tanggal_bayar' => 'date',
        'diverifikasi_at' => 'datetime',
    ];

    // Relasi ke penyewaan
    public function penyewaan()
    {
        return $this->belongsTo(Penyewaan::class, 'penyewaan_id');
    }
}