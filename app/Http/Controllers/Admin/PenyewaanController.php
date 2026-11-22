<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Penyewaan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PenyewaanController extends Controller
{
    // Menampilkan daftar penyewaan
    public function index()
    {
        $penyewaans = Penyewaan::with('alat')
            ->latest()
            ->get();

        return view('admin.penyewaan.index', compact('penyewaans'));
    }

    // Menyetujui penyewaan
    public function setujui($id)
    {
        $hasil = DB::transaction(function () use ($id) {
            $penyewaan = Penyewaan::whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();

            // Hanya pesanan berstatus menunggu yang dapat disetujui
            if ($penyewaan->status !== 'menunggu') {
                return 'sudah_diproses';
            }

            $alat = $penyewaan->alat()
                ->lockForUpdate()
                ->first();

            if (!$alat) {
                return 'alat_tidak_ditemukan';
            }

            // Pastikan stok masih mencukupi
            if ($alat->stok < $penyewaan->jumlah) {
                return 'stok_tidak_cukup';
            }

            // Kurangi stok dan setujui pesanan
            $alat->stok -= $penyewaan->jumlah;
            $alat->save();

            $penyewaan->status = 'disetujui';
            $penyewaan->save();

            return 'berhasil';
        });

        if ($hasil === 'sudah_diproses') {
            return back()->with(
                'error',
                'Pesanan ini sudah diproses sebelumnya.'
            );
        }

        if ($hasil === 'alat_tidak_ditemukan') {
            return back()->with(
                'error',
                'Data alat tidak ditemukan. Pesanan belum disetujui.'
            );
        }

        if ($hasil === 'stok_tidak_cukup') {
            return back()->with(
                'error',
                'Stok alat tidak mencukupi. Pesanan belum disetujui.'
            );
        }

        return back()->with(
            'success',
            'Pesanan berhasil disetujui dan stok alat telah diperbarui.'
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

        if (!Storage::disk('local')->exists($penyewaan->foto_ktp)) {
            abort(404, 'File foto KTP tidak ditemukan.');
        }

        return response()->file(
            Storage::disk('local')->path($penyewaan->foto_ktp)
        );
    }
}
