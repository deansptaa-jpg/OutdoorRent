<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use App\Models\Penyewaan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Carbon\Carbon;

class PenyewaanController extends Controller
{
    // FORM PENYEWAAN
    public function create($id)
    {
        $alat = Alat::findOrFail($id);

        return view('penyewaan.create', compact('alat'));
    }

    // SIMPAN PESANAN
    public function store(Request $request)
    {
        $request->validate([
            'alat_id' => 'required|exists:alats,id',
            'nama_penyewa' => 'required|string|max:255',
            'no_hp' => 'required|string|max:20',
            'foto_ktp' => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'tanggal_sewa' => 'required|date|after_or_equal:today',
            'tanggal_kembali' => 'required|date|after:tanggal_sewa',
            'jumlah' => 'required|integer|min:1',
        ], [
            'foto_ktp.required' => 'Foto KTP wajib diunggah.',
            'foto_ktp.image' => 'File harus berupa gambar.',
            'foto_ktp.mimes' => 'Foto KTP harus JPG, JPEG, atau PNG.',
            'foto_ktp.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        $alat = Alat::findOrFail($request->alat_id);

        if ($request->jumlah > $alat->stok) {
            return back()
                ->withInput($request->except('foto_ktp'))
                ->withErrors([
                    'jumlah' => 'Jumlah alat melebihi stok yang tersedia.',
                ]);
        }

        // HITUNG LAMA SEWA
        $lamaSewa = Carbon::parse($request->tanggal_sewa)
            ->diffInDays(Carbon::parse($request->tanggal_kembali));

        $totalHarga = $alat->harga_sewa * $request->jumlah * $lamaSewa;

        // SIMPAN FOTO KTP
        $fotoKtp = $request->file('foto_ktp')->store('ktp', 'local');

        try {
            $penyewaan = Penyewaan::create([
                'alat_id' => $alat->id,
                'nama_penyewa' => $request->nama_penyewa,
                'no_hp' => $request->no_hp,
                'foto_ktp' => $fotoKtp,
                'tanggal_sewa' => $request->tanggal_sewa,
                'tanggal_kembali' => $request->tanggal_kembali,
                'jumlah' => $request->jumlah,
                'total_harga' => $totalHarga,
                'status' => 'menunggu',
                'status_token' => Str::random(64),
            ]);
        } catch (\Throwable $e) {
            Storage::disk('local')->delete($fotoKtp);
            throw $e;
        }

        // SIMPAN TOKEN PESANAN KE SESSION
        session([
            'last_order_token' => $penyewaan->status_token
        ]);

        return redirect()
            ->route('penyewaan.status', $penyewaan->status_token)
            ->with('success', 'Pemesanan berhasil dibuat! Silakan tunggu konfirmasi admin.');
    }

    // TAMPILKAN STATUS PESANAN
    public function status($token)
    {
        $penyewaan = Penyewaan::with([
            'alat',
            'pembayaran'
        ])
            ->where('status_token', $token)
            ->first();

        if (!$penyewaan) {
            return redirect()
                ->route('penyewaan.cek-status')
                ->with('error', 'Pesanan tidak ditemukan.');
        }

        // JIKA PESANAN DITOLAK, TETAP TAMPILKAN STATUS
        if ($penyewaan->status === 'ditolak') {
            return view('penyewaan.status', compact('penyewaan'));
        }

        // JIKA PEMBAYARAN SUDAH LUNAS, ARAHKAN KE HALAMAN PENGAMBILAN
        if (
            $penyewaan->status === 'disetujui' &&
            $penyewaan->pembayaran &&
            $penyewaan->pembayaran->status === 'lunas'
        ) {
            return redirect()->route(
                'penyewaan.pengambilan',
                $penyewaan->status_token
            );
        }

        return view('penyewaan.status', compact('penyewaan'));
    }

    // HALAMAN INFORMASI PENGAMBILAN
    public function pengambilan($token)
    {
        $penyewaan = Penyewaan::with([
            'alat',
            'pembayaran'
        ])
            ->where('status_token', $token)
            ->first();

        if (!$penyewaan) {
            return redirect()
                ->route('penyewaan.cek-status')
                ->with('error', 'Pesanan tidak ditemukan.');
        }

        // PASTIKAN PESANAN SUDAH DISETUJUI DAN LUNAS
        if (
            $penyewaan->status !== 'disetujui' ||
            !$penyewaan->pembayaran ||
            $penyewaan->pembayaran->status !== 'lunas'
        ) {
            return redirect()
                ->route('penyewaan.status', $token)
                ->with('error', 'Informasi pengambilan hanya tersedia setelah pesanan disetujui dan pembayaran lunas.');
        }

        return view('penyewaan.pengambilan', compact('penyewaan'));
    }

    // CEK STATUS PESANAN TERAKHIR
    public function cekStatusForm()
    {
        $token = session('last_order_token');

        if ($token) {
            $penyewaan = Penyewaan::where('status_token', $token)
                ->first();

            if ($penyewaan) {
                return redirect()->route(
                    'penyewaan.status',
                    $penyewaan->status_token
                );
            }
        }

        return view('penyewaan.cek-status');
    }

    // PENCARIAN MANUAL
    public function cekStatusCari(Request $request)
    {
        $request->validate([
            'status_token' => 'required|string|size:64',
        ], [
            'status_token.required' => 'Kode akses pesanan wajib diisi.',
            'status_token.size' => 'Kode akses pesanan harus 64 karakter.',
        ]);

        $token = trim($request->status_token);

        $penyewaan = Penyewaan::where('status_token', $token)
            ->first();

        if (!$penyewaan) {
            return back()
                ->withInput()
                ->withErrors([
                    'status_token' => 'Pesanan tidak ditemukan.',
                ]);
        }

        session([
            'last_order_token' => $penyewaan->status_token
        ]);

        return redirect()->route(
            'penyewaan.status',
            $penyewaan->status_token
        );
    }
}