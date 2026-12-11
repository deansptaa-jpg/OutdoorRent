<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use App\Models\Pengeluaran;
use Illuminate\Http\Request;
use Carbon\Carbon;

class LaporanKeuanganController extends Controller
{
    public function index(Request $request)
    {
        // VALIDASI FILTER TANGGAL
        $request->validate([
            'tanggal_mulai' => 'nullable|date|required_with:tanggal_akhir',
            'tanggal_akhir' => 'nullable|date|required_with:tanggal_mulai|after_or_equal:tanggal_mulai',
        ]);

        $tanggalMulai = $request->tanggal_mulai;
        $tanggalAkhir = $request->tanggal_akhir;

        // =====================================
        // QUERY PEMASUKAN
        // =====================================

        $pemasukanQuery = Pembayaran::with(['penyewaan.alat'])
            ->where('status', 'lunas')
            ->whereNotNull('diverifikasi_at');

        if ($tanggalMulai && $tanggalAkhir) {
            $pemasukanQuery->whereBetween('diverifikasi_at', [
                Carbon::parse($tanggalMulai)->startOfDay(),
                Carbon::parse($tanggalAkhir)->endOfDay(),
            ]);
        }

        $pemasukans = $pemasukanQuery
            ->orderByDesc('diverifikasi_at')
            ->get();

        // TOTAL PEMASUKAN
        $totalPemasukan = $pemasukans->sum('jumlah_bayar');

        // JUMLAH TRANSAKSI
        $jumlahTransaksi = $pemasukans->count();

        // RATA-RATA PEMASUKAN
        $rataRataPemasukan = $jumlahTransaksi > 0
            ? $totalPemasukan / $jumlahTransaksi
            : 0;


        // =====================================
        // QUERY PENGELUARAN
        // =====================================

        $pengeluaranQuery = Pengeluaran::query();

        if ($tanggalMulai && $tanggalAkhir) {
            $pengeluaranQuery->whereBetween('tanggal_pengeluaran', [
                $tanggalMulai,
                $tanggalAkhir,
            ]);
        }

        $pengeluarans = $pengeluaranQuery
            ->orderByDesc('tanggal_pengeluaran')
            ->get();

        // TOTAL PENGELUARAN
        $totalPengeluaran = $pengeluarans->sum('jumlah');

        // JUMLAH PENGELUARAN
        $jumlahPengeluaran = $pengeluarans->count();

        // PENDAPATAN BERSIH
        $pendapatanBersih = $totalPemasukan - $totalPengeluaran;


        // =====================================
        // GRAFIK PEMASUKAN DAN PENGELUARAN
        // 6 BULAN TERAKHIR
        // =====================================

        $awalGrafik = now()->startOfMonth()->subMonths(5);
        $akhirGrafik = now()->endOfMonth();

        $dataGrafikPemasukan = Pembayaran::where('status', 'lunas')
            ->whereNotNull('diverifikasi_at')
            ->whereBetween('diverifikasi_at', [
                $awalGrafik,
                $akhirGrafik,
            ])
            ->get()
            ->groupBy(function ($item) {
                return Carbon::parse($item->diverifikasi_at)->format('Y-m');
            });

        $dataGrafikPengeluaran = Pengeluaran::whereBetween(
            'tanggal_pengeluaran',
            [
                $awalGrafik->toDateString(),
                $akhirGrafik->toDateString(),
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
                $dataGrafikPemasukan->get($key, collect())->sum('jumlah_bayar')
            );

            $grafikPengeluaran[] = (float) (
                $dataGrafikPengeluaran->get($key, collect())->sum('jumlah')
            );
        }


        // =====================================
        // KIRIM DATA KE VIEW
        // =====================================

        return view('admin.laporan-keuangan.index', compact(
            'pemasukans',
            'pengeluarans',
            'totalPemasukan',
            'totalPengeluaran',
            'pendapatanBersih',
            'jumlahTransaksi',
            'jumlahPengeluaran',
            'rataRataPemasukan',
            'tanggalMulai',
            'tanggalAkhir',
            'labelGrafik',
            'grafikPemasukan',
            'grafikPengeluaran'
        ));
    }
}