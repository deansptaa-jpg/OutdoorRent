<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Alat;
use App\Models\Penyewaan;
use App\Models\Pembayaran;
use App\Models\Pengeluaran;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // =====================================
        // STATISTIK PERALATAN
        // =====================================

        $totalAlat = Alat::count();

        $totalStok = Alat::sum('stok');

        $stokTersedia = Alat::where('stok', '>', 0)->count();

        $stokHabis = Alat::where('stok', '<=', 0)->count();


        // =====================================
        // STATISTIK PENYEWAAN
        // =====================================

        $totalPenyewaan = Penyewaan::count();

        $penyewaanMenunggu = Penyewaan::where(
            'status',
            'menunggu'
        )->count();

        $penyewaanAktif = Penyewaan::where(
            'status',
            'disetujui'
        )->count();

        $menungguPengembalian = Penyewaan::where(
            'status',
            'disetujui'
        )->where(function ($query) {
            $query->whereNull('status_pengembalian')
                ->orWhere('status_pengembalian', '!=', 'sudah_dikembalikan');
        })->count();

        $pengembalianTerlambat = Penyewaan::where(
            'status',
            'disetujui'
        )
            ->whereDate('tanggal_kembali', '<', today())
            ->where(function ($query) {
                $query->whereNull('status_pengembalian')
                    ->orWhere('status_pengembalian', '!=', 'sudah_dikembalikan');
            })
            ->count();

        $totalDikembalikan = Penyewaan::where(
            'status_pengembalian',
            'sudah_dikembalikan'
        )->count();


        // =====================================
        // STATISTIK KEUANGAN
        // =====================================

        $totalPemasukan = Pembayaran::where('status', 'lunas')
            ->whereNotNull('diverifikasi_at')
            ->sum('jumlah_bayar');

        $totalPengeluaran = Pengeluaran::sum('jumlah');

        $pendapatanBersih = $totalPemasukan - $totalPengeluaran;


        // =====================================
        // GRAFIK KEUANGAN 6 BULAN TERAKHIR
        // =====================================

        $awalGrafik = now()->startOfMonth()->subMonths(5);
        $akhirGrafik = now()->endOfMonth();

        $dataPemasukan = Pembayaran::where('status', 'lunas')
            ->whereNotNull('diverifikasi_at')
            ->whereBetween('diverifikasi_at', [
                $awalGrafik,
                $akhirGrafik
            ])
            ->get()
            ->groupBy(function ($item) {
                return Carbon::parse($item->diverifikasi_at)->format('Y-m');
            });

        $dataPengeluaran = Pengeluaran::whereBetween(
            'tanggal_pengeluaran',
            [
                $awalGrafik->toDateString(),
                $akhirGrafik->toDateString()
            ]
        )
            ->get()
            ->groupBy(function ($item) {
                return Carbon::parse($item->tanggal_pengeluaran)->format('Y-m');
            });

        $labelGrafik = [];
        $grafikPemasukan = [];
        $grafikPengeluaran = [];

        for ($i = 5; $i >= 0; $i--) {

            $bulan = now()->startOfMonth()->subMonths($i);

            $key = $bulan->format('Y-m');

            $labelGrafik[] = $bulan->translatedFormat('M Y');

            $grafikPemasukan[] = (float) (
                $dataPemasukan->get($key, collect())->sum('jumlah_bayar')
            );

            $grafikPengeluaran[] = (float) (
                $dataPengeluaran->get($key, collect())->sum('jumlah')
            );
        }


        // =====================================
        // PENYEWAAN TERBARU
        // =====================================

        $penyewaanTerbaru = Penyewaan::with(['alat', 'pembayaran'])
            ->latest()
            ->take(5)
            ->get();


        // =====================================
        // KONDISI PENGEMBALIAN
        // =====================================

        $pengembalianBaik = Penyewaan::where(
            'kondisi_pengembalian',
            'baik'
        )->count();

        $pengembalianRusak = Penyewaan::where(
            'kondisi_pengembalian',
            'rusak'
        )->count();

        $pengembalianHilang = Penyewaan::where(
            'kondisi_pengembalian',
            'hilang'
        )->count();


        return view('admin.dashboard', compact(
            'totalAlat',
            'totalStok',
            'stokTersedia',
            'stokHabis',
            'totalPenyewaan',
            'penyewaanMenunggu',
            'penyewaanAktif',
            'menungguPengembalian',
            'pengembalianTerlambat',
            'totalDikembalikan',
            'totalPemasukan',
            'totalPengeluaran',
            'pendapatanBersih',
            'labelGrafik',
            'grafikPemasukan',
            'grafikPengeluaran',
            'penyewaanTerbaru',
            'pengembalianBaik',
            'pengembalianRusak',
            'pengembalianHilang'
        ));
    }
}