<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class PembayaranController extends Controller
{
    // Menampilkan halaman pembayaran pelanggan
    public function show($token)
    {
        $pembayaran = Pembayaran::with([
            'penyewaan.alat'
        ])
            ->where('access_token', $token)
            ->firstOrFail();

        return view('pembayaran.show', compact('pembayaran'));
    }

    // Menyimpan pembayaran pelanggan
    public function store(Request $request, $token)
    {
        // Cari tagihan berdasarkan token
        $pembayaran = Pembayaran::where('access_token', $token)
            ->firstOrFail();

        // Pastikan pembayaran belum dikirim
        if ($pembayaran->status !== 'belum_dibayar') {
            return back()->with(
                'error',
                'Pembayaran sudah dikirim atau sedang diproses.'
            );
        }

        // Validasi pembayaran
        $request->validate([
            'metode_pembayaran' => 'required|in:transfer_bank,tunai',

            'bukti_pembayaran' => [
                'required_if:metode_pembayaran,transfer_bank',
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
                'Bukti transfer wajib diunggah.',

            'bukti_pembayaran.image' =>
                'File bukti pembayaran harus berupa gambar.',

            'bukti_pembayaran.mimes' =>
                'Bukti pembayaran harus JPG, JPEG, atau PNG.',

            'bukti_pembayaran.max' =>
                'Ukuran bukti pembayaran maksimal 2 MB.',
        ]);

        // Simpan bukti transfer jika menggunakan transfer bank
        $buktiPembayaran = null;

        if ($request->metode_pembayaran === 'transfer_bank') {
            $buktiPembayaran = $request->file('bukti_pembayaran')
                ->store('bukti-pembayaran', 'local');
        }

        try {
            DB::transaction(function () use (
                $pembayaran,
                $request,
                $buktiPembayaran
            ) {
                // Kunci data pembayaran agar tidak diproses bersamaan
                $dataPembayaran = Pembayaran::whereKey($pembayaran->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                // Periksa kembali status pembayaran
                if ($dataPembayaran->status !== 'belum_dibayar') {
                    throw new \RuntimeException(
                        'Pembayaran sudah dikirim atau sedang diproses.'
                    );
                }

                // Simpan data pembayaran
                $dataPembayaran->metode_pembayaran =
                    $request->metode_pembayaran;

                $dataPembayaran->bukti_pembayaran =
                    $buktiPembayaran;

                $dataPembayaran->tanggal_bayar =
                    Carbon::today();

                $dataPembayaran->status =
                    'menunggu_verifikasi';

                $dataPembayaran->save();
            });
        } catch (\Throwable $e) {

            // Hapus file jika penyimpanan gagal
            if ($buktiPembayaran) {
                Storage::disk('local')->delete($buktiPembayaran);
            }

            if ($e instanceof \RuntimeException) {
                return back()->with('error', $e->getMessage());
            }

            throw $e;
        }

        return redirect()
            ->route('pembayaran.show', $token)
            ->with(
                'success',
                'Pembayaran berhasil dikirim. Silakan tunggu verifikasi admin.'
            );
    }
}