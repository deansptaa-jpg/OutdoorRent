<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Penyewaan;
use App\Models\Pembayaran;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PenyewaanController extends Controller
{
    // Menampilkan daftar penyewaan
    public function index()
    {
        $penyewaans = Penyewaan::with(['alat', 'pembayaran'])
            ->latest()
            ->get();

        return view('admin.penyewaan.index', compact('penyewaans'));
    }

    // Menyetujui penyewaan dan membuat tagihan pembayaran
    public function setujui($id)
    {
        $hasil = DB::transaction(function () use ($id) {

            $penyewaan = Penyewaan::whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();

            // Periksa status penyewaan
            if ($penyewaan->status !== 'menunggu') {
                return 'sudah_diproses';
            }

            // Periksa data alat
            $alat = $penyewaan->alat()
                ->lockForUpdate()
                ->first();

            if (!$alat) {
                return 'alat_tidak_ditemukan';
            }

            // Periksa ketersediaan stok
            if ($alat->stok < $penyewaan->jumlah) {
                return 'stok_tidak_cukup';
            }

            // Kurangi stok alat
            $alat->stok -= $penyewaan->jumlah;
            $alat->save();

            // Ubah status penyewaan
            $penyewaan->status = 'disetujui';
            $penyewaan->save();

            // Buat tagihan pembayaran
            Pembayaran::firstOrCreate(
                [
                    'penyewaan_id' => $penyewaan->id,
                ],
                [
                    'access_token' => Str::random(64),
                    'jumlah_bayar' => $penyewaan->total_harga,
                    'status' => 'belum_dibayar',
                ]
            );

            return 'berhasil';
        });

        // Pesanan sudah diproses
        if ($hasil === 'sudah_diproses') {
            return back()->with(
                'error',
                'Pesanan ini sudah diproses sebelumnya.'
            );
        }

        // Alat tidak ditemukan
        if ($hasil === 'alat_tidak_ditemukan') {
            return back()->with(
                'error',
                'Data alat tidak ditemukan. Pesanan belum disetujui.'
            );
        }

        // Stok tidak mencukupi
        if ($hasil === 'stok_tidak_cukup') {
            return back()->with(
                'error',
                'Stok alat tidak mencukupi. Pesanan belum disetujui.'
            );
        }

        return back()->with(
            'success',
            'Pesanan berhasil disetujui dan tagihan pembayaran berhasil dibuat.'
        );
    }

    // Menolak penyewaan
    public function tolak($id)
    {
        $penyewaan = Penyewaan::findOrFail($id);

        if ($penyewaan->status !== 'menunggu') {
            return back()->with(
                'error',
                'Hanya pesanan berstatus menunggu yang dapat ditolak.'
            );
        }

        $penyewaan->status = 'ditolak';
        $penyewaan->save();

        return back()->with(
            'success',
            'Pesanan berhasil ditolak.'
        );
    }

    // Menampilkan foto KTP dari penyimpanan privat
    public function fotoKtp($id)
    {
        $penyewaan = Penyewaan::findOrFail($id);

        if (!$penyewaan->foto_ktp) {
            abort(404, 'Foto KTP tidak tersedia.');
        }

        $disk = Storage::disk('local');

        if (!$disk->exists($penyewaan->foto_ktp)) {
            abort(404, 'File foto KTP tidak ditemukan.');
        }

        // Ambil isi file
        $file = $disk->get($penyewaan->foto_ktp);

        // Tentukan format gambar
        $extension = strtolower(
            pathinfo($penyewaan->foto_ktp, PATHINFO_EXTENSION)
        );

        $mimeType = match ($extension) {
            'jpg', 'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            default => 'application/octet-stream',
        };

        return response($file)
            ->header('Content-Type', $mimeType)
            ->header('Content-Disposition', 'inline');
    }
}