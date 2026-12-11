<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengeluaran;
use Illuminate\Http\Request;

class PengeluaranController extends Controller
{
    public function index()
    {
        $pengeluarans = Pengeluaran::latest('tanggal_pengeluaran')
            ->latest()
            ->get();

        $totalPengeluaran = $pengeluarans->sum('jumlah');
        $jumlahPengeluaran = $pengeluarans->count();

        $pengeluaranBulanIni = Pengeluaran::whereMonth(
            'tanggal_pengeluaran',
            now()->month
        )->whereYear(
            'tanggal_pengeluaran',
            now()->year
        )->sum('jumlah');

        return view('admin.pengeluaran.index', compact(
            'pengeluarans',
            'totalPengeluaran',
            'jumlahPengeluaran',
            'pengeluaranBulanIni'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_pengeluaran' => 'required|string|max:255',
            'keterangan' => 'nullable|string',
            'jumlah' => 'required|numeric|min:1',
            'tanggal_pengeluaran' => 'required|date',
        ]);

        Pengeluaran::create($validated);

        return redirect()
            ->route('admin.pengeluaran.index')
            ->with('success', 'Data pengeluaran berhasil ditambahkan.');
    }

    public function update(Request $request, Pengeluaran $pengeluaran)
    {
        $validated = $request->validate([
            'nama_pengeluaran' => 'required|string|max:255',
            'keterangan' => 'nullable|string',
            'jumlah' => 'required|numeric|min:1',
            'tanggal_pengeluaran' => 'required|date',
        ]);

        $pengeluaran->update($validated);

        return redirect()
            ->route('admin.pengeluaran.index')
            ->with('success', 'Data pengeluaran berhasil diperbarui.');
    }

    public function destroy(Pengeluaran $pengeluaran)
    {
        $pengeluaran->delete();

        return redirect()
            ->route('admin.pengeluaran.index')
            ->with('success', 'Data pengeluaran berhasil dihapus.');
    }
}