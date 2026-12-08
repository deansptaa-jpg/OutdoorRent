<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PembayaranController extends Controller
{
    // MENAMPILKAN HALAMAN PEMBAYARAN
    public function show($token)
    {
        $pembayaran = Pembayaran::with([
            'penyewaan.alat'
        ])
            ->where('access_token', $token)
            ->firstOrFail();

        // JIKA PEMBAYARAN SUDAH LUNAS
        // ARAHKAN PELANGGAN KE INFORMASI PENGAMBILAN
        if (
            $pembayaran->status === 'lunas' &&
            $pembayaran->penyewaan &&
            $pembayaran->penyewaan->status === 'disetujui'
        ) {
            return redirect()->route(
                'penyewaan.pengambilan',
                $pembayaran->penyewaan->status_token
            );
        }

        return view('pembayaran.show', compact('pembayaran'));
    }


    // MENYIMPAN PEMBAYARAN
    public function store(Request $request, $token)
    {
        $pembayaran = Pembayaran::where('access_token', $token)
            ->firstOrFail();

        // VALIDASI METODE DAN BUKTI PEMBAYARAN
        $request->validate([
            'metode_pembayaran' => 'required|in:qris,tunai',

            'bukti_pembayaran' => [
                'required_if:metode_pembayaran,qris',
                'nullable',
                'image',
                'mimes:jpg,jpeg,png',
                'max:2048',
            ],
        ], [
            'metode_pembayaran.required' =>
                'Silakan pilih metode pembayaran.',

            'metode_pembayaran.in' =>
                'Metode pembayaran tidak valid.',

            'bukti_pembayaran.required_if' =>
                'Bukti pembayaran QRIS wajib diunggah.',

            'bukti_pembayaran.image' =>
                'Bukti pembayaran harus berupa gambar.',

            'bukti_pembayaran.mimes' =>
                'Format bukti pembayaran harus JPG, JPEG, atau PNG.',

            'bukti_pembayaran.max' =>
                'Ukuran bukti pembayaran maksimal 2 MB.',
        ]);

        // CEK STATUS AWAL
        if ($pembayaran->status !== 'belum_dibayar') {
            return back()->with(
                'error',
                'Pembayaran sudah dikirim atau sedang diproses.'
            );
        }

        // SIMPAN BUKTI QRIS
        $buktiPembayaran = null;

        if ($request->metode_pembayaran === 'qris') {
            $buktiPembayaran = $request->file('bukti_pembayaran')
                ->store('bukti-pembayaran', 'local');
        }

        try {

            DB::transaction(function () use (
                $pembayaran,
                $request,
                $buktiPembayaran
            ) {

                $dataPembayaran = Pembayaran::whereKey($pembayaran->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                // CEK ULANG STATUS
                if ($dataPembayaran->status !== 'belum_dibayar') {
                    throw new \RuntimeException(
                        'Pembayaran sudah dikirim atau sedang diproses.'
                    );
                }

                // SIMPAN DATA PEMBAYARAN
                $dataPembayaran->metode_pembayaran =
                    $request->metode_pembayaran;

                $dataPembayaran->bukti_pembayaran =
                    $buktiPembayaran;

                $dataPembayaran->tanggal_bayar = now();

                $dataPembayaran->status = 'menunggu_verifikasi';

                $dataPembayaran->save();
            });

        } catch (\Throwable $e) {

            // HAPUS FILE JIKA PENYIMPANAN GAGAL
            if ($buktiPembayaran) {
                Storage::disk('local')->delete($buktiPembayaran);
            }

            if ($e instanceof \RuntimeException) {
                return back()->with('error', $e->getMessage());
            }

            throw $e;
        }

        // KEMBALI KE HALAMAN PEMBAYARAN
        return redirect()
            ->route('pembayaran.show', $token)
            ->with(
                'success',
                'Konfirmasi pembayaran berhasil dikirim. Silakan tunggu verifikasi admin.'
            );
    }
}