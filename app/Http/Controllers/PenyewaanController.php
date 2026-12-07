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
    // ==========================================
    // FORM PEMESANAN
    // ==========================================

    public function create($id)
    {
        $alat = Alat::findOrFail($id);

        return view('penyewaan.create', compact('alat'));
    }

    // ==========================================
    // MENYIMPAN PEMESANAN
    // ==========================================

    public function store(Request $request)
    {
        // Validasi data penyewaan dan foto KTP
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
            'foto_ktp.image' => 'File yang diunggah harus berupa gambar.',
            'foto_ktp.mimes' => 'Foto KTP harus berformat JPG, JPEG, atau PNG.',
            'foto_ktp.max' => 'Ukuran foto KTP maksimal 2 MB.',
        ]);

        $alat = Alat::findOrFail($request->alat_id);

        // Periksa stok alat
        if ($request->jumlah > $alat->stok) {
            return back()
                ->withInput($request->except('foto_ktp'))
                ->withErrors([
                    'jumlah' => 'Jumlah alat melebihi stok yang tersedia.',
                ]);
        }

        // Hitung lama penyewaan
        $lamaSewa = Carbon::parse($request->tanggal_sewa)
            ->diffInDays(Carbon::parse($request->tanggal_kembali));

        $totalHarga = $alat->harga_sewa * $request->jumlah * $lamaSewa;

        // Simpan foto KTP di penyimpanan privat
        $fotoKtp = $request->file('foto_ktp')
            ->store('ktp', 'local');

        try {
            // Simpan data penyewaan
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
            // Hapus foto jika penyimpanan data gagal
            Storage::disk('local')->delete($fotoKtp);

            throw $e;
        }

        // Arahkan pelanggan ke halaman status pesanan
        return redirect()
            ->route('penyewaan.status', $penyewaan->status_token)
            ->with(
                'success',
                'Pemesanan berhasil dibuat! Silakan tunggu konfirmasi admin.'
            );
    }

    // ==========================================
    // STATUS PESANAN PELANGGAN
    // ==========================================

    public function status($token)
    {
        $penyewaan = Penyewaan::with([
            'alat',
            'pembayaran'
        ])
            ->where('status_token', $token)
            ->firstOrFail();

        return view('penyewaan.status', compact('penyewaan'));
    }

    // ==========================================
    // FORM CEK STATUS PESANAN
    // ==========================================

    public function cekStatusForm()
    {
        return view('penyewaan.cek-status');
    }

    // ==========================================
    // MENCARI STATUS PESANAN
    // ==========================================

    public function cekStatusCari(Request $request)
    {
        $request->validate([
            'status_token' => 'required|string|size:64',
        ], [
            'status_token.required' => 'Kode akses pesanan wajib diisi.',
            'status_token.size' => 'Kode akses pesanan tidak valid.',
        ]);

        $penyewaan = Penyewaan::where(
            'status_token',
            $request->status_token
        )->first();

        if (!$penyewaan) {
            return back()
                ->withInput()
                ->withErrors([
                    'status_token' => 'Pesanan tidak ditemukan. Periksa kembali kode akses kamu.',
                ]);
        }

        return redirect()->route(
            'penyewaan.status',
            $penyewaan->status_token
        );
    }
}