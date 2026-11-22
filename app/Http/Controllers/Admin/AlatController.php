<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Alat;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\File;

class AlatController extends Controller
{
    /**
     * Daftar kategori alat OutdoorRent.
     */
    private function kategoriAlat(): array
    {
        return [
            'Camping',
            'Pendakian',
            'Memasak',
            'Penerangan',
            'Perlengkapan Pendukung',
        ];
    }

    /**
     * Menampilkan daftar alat.
     */
    public function index()
    {
        $alats = Alat::latest()->get();

        return view('admin.alat.index', compact('alats'));
    }

    /**
     * Menampilkan formulir tambah alat.
     */
    public function create()
    {
        $kategoris = $this->kategoriAlat();

        return view('admin.alat.create', compact('kategoris'));
    }

    /**
     * Menyimpan alat baru beserta gambarnya.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_alat' => 'required|string|max:255',
            'kategori' => [
                'required',
                'string',
                Rule::in($this->kategoriAlat()),
            ],
            'deskripsi' => 'nullable|string',
            'harga_sewa' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('gambar')) {
            $folder = public_path('gambar_alat');

            if (!File::exists($folder)) {
                File::makeDirectory($folder, 0755, true);
            }

            $gambar = $request->file('gambar');
            $namaGambar = time() . '_' . uniqid() . '.' .
                $gambar->getClientOriginalExtension();

            $gambar->move($folder, $namaGambar);

            $validated['gambar'] = $namaGambar;
        }

        Alat::create($validated);

        return redirect()
            ->route('admin.alat.index')
            ->with('success', 'Alat outdoor berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail alat.
     */
    public function show(string $id)
    {
        $alat = Alat::findOrFail($id);

        return view('admin.alat.show', compact('alat'));
    }

    /**
     * Menampilkan formulir edit alat.
     */
    public function edit(string $id)
    {
        $alat = Alat::findOrFail($id);
        $kategoris = $this->kategoriAlat();

        return view(
            'admin.alat.edit',
            compact('alat', 'kategoris')
        );
    }

    /**
     * Memperbarui data alat beserta gambarnya.
     */
    public function update(Request $request, string $id)
    {
        $alat = Alat::findOrFail($id);

        $validated = $request->validate([
            'nama_alat' => 'required|string|max:255',
            'kategori' => [
                'required',
                'string',
                Rule::in($this->kategoriAlat()),
            ],
            'deskripsi' => 'nullable|string',
            'harga_sewa' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('gambar')) {
            $folder = public_path('gambar_alat');

            if (!File::exists($folder)) {
                File::makeDirectory($folder, 0755, true);
            }

            $gambar = $request->file('gambar');
            $namaGambar = time() . '_' . uniqid() . '.' .
                $gambar->getClientOriginalExtension();

            $gambar->move($folder, $namaGambar);

            // Hapus gambar lama jika tersimpan di folder gambar_alat.
            if ($alat->gambar && File::exists($folder . DIRECTORY_SEPARATOR . $alat->gambar)) {
                File::delete($folder . DIRECTORY_SEPARATOR . $alat->gambar);
            }

            $validated['gambar'] = $namaGambar;
        } else {
            // Jika tidak memilih gambar baru, pertahankan gambar lama.
            unset($validated['gambar']);
        }

        $alat->update($validated);

        return redirect()
            ->route('admin.alat.index')
            ->with('success', 'Data alat berhasil diperbarui.');
    }

    /**
     * Menghapus alat.
     */
    public function destroy(string $id)
    {
        $alat = Alat::findOrFail($id);

        // Hapus gambar alat jika ada.
        if ($alat->gambar) {
            $pathGambar = public_path('gambar_alat/' . $alat->gambar);

            if (File::exists($pathGambar)) {
                File::delete($pathGambar);
            }
        }

        $alat->delete();

        return redirect()
            ->route('admin.alat.index')
            ->with('success', 'Alat outdoor berhasil dihapus.');
    }
}