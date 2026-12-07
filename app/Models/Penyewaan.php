<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penyewaan extends Model
{
    use HasFactory;

    protected $fillable = [
        'alat_id',
        'nama_penyewa',
        'no_hp',
        'foto_ktp',
        'tanggal_sewa',
        'tanggal_kembali',
        'jumlah',
        'total_harga',
        'status',
        'status_token',
    ];

    // Relasi ke alat
    public function alat()
    {
        return $this->belongsTo(Alat::class);
    }

    // Relasi ke pembayaran
    public function pembayaran()
    {
        return $this->hasOne(Pembayaran::class, 'penyewaan_id');
    }
}