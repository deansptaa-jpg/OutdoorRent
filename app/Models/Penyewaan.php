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
        'status_pengembalian',
        'tanggal_pengembalian_aktual',
        'kondisi_pengembalian',
        'catatan_pengembalian',
    ];

    protected $casts = [
        'tanggal_sewa' => 'date',
        'tanggal_kembali' => 'date',
        'tanggal_pengembalian_aktual' => 'datetime',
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