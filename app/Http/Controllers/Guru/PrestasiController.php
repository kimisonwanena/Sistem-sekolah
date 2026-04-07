<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Prestasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PrestasiController extends Controller
{
    public function index()
    {
        $prestasis = Prestasi::orderBy('created_at', 'desc')->paginate(10);
        return view('guru.prestasi.index', compact('prestasis'));
    }

    public function create()
    {
        return view('guru.prestasi.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required',
            'peringkat' => 'required',
            'tingkat' => 'required',
            'deskripsi' => 'required',
            'kategori' => 'required',
            'tahun' => 'required',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('prestasi', 'public');
        }

        Prestasi::create($data);

        return redirect()->route('guru.prestasi.index')->with('success', 'Prestasi berhasil ditambahkan');
    }

    public function show(Prestasi $produksi)
    {
        return view('guru.prestasi.show', compact('produksi'));
    }

    public function edit(Prestasi $produksi)
    {
        return view('guru.prestasi.edit', compact('produksi'));
    }

    public function update(Request $request, Prestasi $produksi)
    {
        $request->validate([
            'judul' => 'required',
            'peringkat' => 'required',
            'tingkat' => 'required',
            'deskripsi' => 'required',
            'kategori' => 'required',
            'tahun' => 'required',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('gambar')) {
            if ($produksi->gambar) {
                Storage::disk('public')->delete($produksi->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('prestasi', 'public');
        }

        $produksi->update($data);

        return redirect()->route('guru.prestasi.index')->with('success', 'Prestasi berhasil diperbarui');
    }

    public function destroy(Prestasi $produksi)
    {
        if ($produksi->gambar) {
            Storage::disk('public')->delete($produksi->gambar);
        }
        $produksi->delete();

        return redirect()->route('guru.prestasi.index')->with('success', 'Prestasi berhasil dihapus');
    }
}
