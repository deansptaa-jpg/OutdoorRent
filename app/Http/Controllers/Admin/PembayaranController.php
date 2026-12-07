<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class PembayaranController extends Controller
{
    // Menampilkan daftar pembayaran
    public function index()
    {
        $pembayarans = Pembayaran::with([
            'penyewaan.alat'
        ])
            ->latest()
            ->get();

        return view('admin.pembayaran.index', compact('pembayarans'));
    }

    // Menyetujui pembayaran
    public function setujui($id)
    {
        $hasil = DB::transaction(function () use ($id) {

            $pembayaran = Pembayaran::whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($pembayaran->status !== 'menunggu_verifikasi') {
                return false;
            }

            $pembayaran->status = 'lunas';
            $pembayaran->diverifikasi_at = now();
            $pembayaran->save();

            return true;
        });

        if (!$hasil) {
            return back()->with(
                'error',
                'Pembayaran sudah diproses sebelumnya.'
            );
        }

        return back()->with(
            'success',
            'Pembayaran berhasil diverifikasi dan dinyatakan lunas.'
        );
    }

    // Menolak pembayaran
    public function tolak(Request $request, $id)
    {
        $request->validate([
            'catatan_admin' => 'required|string|max:1000',
        ], [
            'catatan_admin.required' => 'Catatan penolakan wajib diisi.',
            'catatan_admin.max' => 'Catatan maksimal 1000 karakter.',
        ]);

        $hasil = DB::transaction(function () use ($request, $id) {

            $pembayaran = Pembayaran::whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($pembayaran->status !== 'menunggu_verifikasi') {
                return false;
            }

            $pembayaran->status = 'ditolak';
            $pembayaran->catatan_admin = $request->catatan_admin;
            $pembayaran->diverifikasi_at = now();

            $pembayaran->save();

            return true;
        });

        if (!$hasil) {
            return back()->with(
                'error',
                'Pembayaran sudah diproses sebelumnya.'
            );
        }

        return back()->with(
            'success',
            'Pembayaran berhasil ditolak.'
        );
    }

    // Menampilkan bukti pembayaran privat
    public function buktiPembayaran($id)
    {
        $pembayaran = Pembayaran::findOrFail($id);

        if (!$pembayaran->bukti_pembayaran) {
            abort(404, 'Bukti pembayaran tidak tersedia.');
        }

        $disk = Storage::disk('local');

        if (!$disk->exists($pembayaran->bukti_pembayaran)) {
            abort(404, 'File bukti pembayaran tidak ditemukan.');
        }

        $file = $disk->get($pembayaran->bukti_pembayaran);

        $extension = strtolower(
            pathinfo(
                $pembayaran->bukti_pembayaran,
                PATHINFO_EXTENSION
            )
        );

        $mimeType = match ($extension) {
            'jpg', 'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            default => 'application/octet-stream',
        };

        return response($file)
            ->header('Content-Type', $mimeType)
            ->header('Content-Disposition', 'inline')
            ->header('X-Content-Type-Options', 'nosniff');
    }
}