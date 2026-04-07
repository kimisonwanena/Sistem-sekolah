<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Fasilitas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FasilitasController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $fasilitas = Fasilitas::orderBy('kategori')->orderBy('urutan')->get();
        return view('admin.fasilitas.index', compact('fasilitas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.fasilitas.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'icon' => 'nullable|string|max:100',
            'urutan' => 'required|integer|min:0',
            'kategori' => 'required|in:kelas,laboratorium,perpustakaan,olahraga,ibadah,lainnya',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'status' => 'boolean',
        ]);

        // upload gambar
        if ($request->hasFile('foto')) {
            $path = $request->file('foto')->store('fasilitas', 'public');
            $validated['gambar'] = $path;
        }

        Fasilitas::create($validated);

        return redirect()->route('admin.fasilitas.index')
            ->with('success', 'Data fasilitas berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show($fasilita)
    {
        $fasilitas = Fasilitas::findOrFail($fasilita);
        return view('admin.fasilitas.show', compact('fasilitas'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($fasilita)
    {
        $fasilitas = Fasilitas::findOrFail($fasilita);
        return view('admin.fasilitas.edit', compact('fasilitas'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $fasilita)
    {
        $fasilitas = Fasilitas::findOrFail($fasilita);
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'icon' => 'nullable|string|max:100',
            'urutan' => 'required|integer|min:0',
            'kategori' => 'required|in:kelas,laboratorium,perpustakaan,olahraga,ibadah,lainnya',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'status' => 'boolean',
        ]);

        // jika ada foto baru
        if ($request->hasFile('foto')) {

            // hapus gambar lama
            if ($fasilitas->gambar) {
                Storage::delete('public/fasilitas/'.$fasilitas->gambar);
            }

            // upload foto baru
            $path = $request->file('foto')->store('fasilitas', 'public');
            $validated['gambar'] = $path;
        }

        $fasilitas->update($validated);

        return redirect()->route('admin.fasilitas.index')
            ->with('success', 'Data fasilitas berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($fasilita)
    {
        $fasilitas = Fasilitas::findOrFail($fasilita);
        // hapus foto jika ada
        if ($fasilitas->gambar) {
            Storage::delete('public/fasilitas/'.$fasilitas->gambar);
        }

        $fasilitas->delete();

        return redirect()->route('admin.fasilitas.index')
            ->with('success', 'Data fasilitas berhasil dihapus!');
    }
}
