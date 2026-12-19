<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Penyewaan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PengembalianController extends Controller
{
    // Menampilkan daftar penyewaan
    public function index()
    {
        $penyewaans = Penyewaan::with(['alat', 'pembayaran'])
            ->where('status', 'disetujui')
            ->orderBy('tanggal_kembali', 'asc')
            ->get();

        return view('admin.pengembalian.index', compact('penyewaans'));
    }

    // Menampilkan detail pengembalian
    public function show($id)
    {
        $penyewaan = Penyewaan::with(['alat', 'pembayaran'])
            ->findOrFail($id);

        if ($penyewaan->status !== 'disetujui') {
            return redirect()
                ->route('admin.pengembalian.index')
                ->with('error', 'Data penyewaan tidak valid.');
        }

        return view('admin.pengembalian.show', compact('penyewaan'));
    }

    // Konfirmasi pengembalian alat
    public function konfirmasi(Request $request, $id)
    {
        $request->validate([
            'kondisi_pengembalian' => 'required|in:baik,rusak,hilang',
            'catatan_pengembalian' => 'nullable|string|max:1000',
        ]);

        $hasil = DB::transaction(function () use ($request, $id) {

            $penyewaan = Penyewaan::whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();

            // Pastikan penyewaan sudah disetujui
            if ($penyewaan->status !== 'disetujui') {
                return 'tidak_valid';
            }

            // Cegah konfirmasi pengembalian dua kali
            if ($penyewaan->status_pengembalian === 'sudah_dikembalikan') {
                return 'sudah_dikembalikan';
            }

            // Kunci data alat agar stok tidak berubah bersamaan
            $alat = $penyewaan->alat()
                ->lockForUpdate()
                ->first();

            if (!$alat) {
                return 'alat_tidak_ditemukan';
            }

            // Tambahkan stok hanya jika kondisi alat baik
            if ($request->kondisi_pengembalian === 'baik') {
                $alat->stok += $penyewaan->jumlah;
                $alat->save();
            }

            // Simpan informasi pengembalian
            $penyewaan->status_pengembalian = 'sudah_dikembalikan';
            $penyewaan->tanggal_pengembalian_aktual = now();
            $penyewaan->kondisi_pengembalian = $request->kondisi_pengembalian;
            $penyewaan->catatan_pengembalian = $request->catatan_pengembalian;
            $penyewaan->save();

            return 'berhasil';
        });

        if ($hasil === 'tidak_valid') {
            return back()->with('error', 'Penyewaan tidak valid.');
        }

        if ($hasil === 'sudah_dikembalikan') {
            return back()->with('error', 'Alat sudah dikonfirmasi dikembalikan sebelumnya.');
        }

        if ($hasil === 'alat_tidak_ditemukan') {
            return back()->with('error', 'Data alat tidak ditemukan.');
        }

        return redirect()
            ->route('admin.pengembalian.index')
            ->with('success', 'Pengembalian berhasil dikonfirmasi dan stok telah diperbarui jika kondisi alat baik.');
    }
}