<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Layanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class LayananController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $layanans = Layanan::latest()->get();
        return view('admin.layanan.index', compact('layanans'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.layanan.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_layanan' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'kategori' => 'required|in:digital,siswa,ekstrakurikuler',
            'icon' => 'nullable|string|max:100',
            'link' => 'nullable|string|max:500',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'status' => 'nullable|boolean',
        ]);

        $data = [
            'nama_layanan' => $request->nama_layanan,
            'deskripsi' => $request->deskripsi,
            'kategori' => $request->kategori,
            'icon' => $request->icon,
            'link' => $request->link,
            'status' => $request->status ?? true,
            'user_id' => Auth::id(),
        ];

// Handle image upload
        if ($request->hasFile('gambar')) {
            $gambar = $request->file('gambar');
            $gambarName = time() . '_' . $gambar->getClientOriginalName();
// Simpan ke public/layanan_images
            $gambar->move(public_path('layanan_images'), $gambarName);
            $data['gambar'] = $gambarName;
        }

        Layanan::create($data);

        return redirect()->route('admin.layanan.index')->with('success', 'Layanan berhasil ditambahkan');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Layanan $layanan)
    {
        return view('admin.layanan.edit', compact('layanan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Layanan $layanan)
    {
        $request->validate([
            'nama_layanan' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'kategori' => 'required|in:digital,siswa,ekstrakurikuler',
            'icon' => 'nullable|string|max:100',
            'link' => 'nullable|string|max:500',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'status' => 'nullable|boolean',
        ]);

        $data = [
            'nama_layanan' => $request->nama_layanan,
            'deskripsi' => $request->deskripsi,
            'kategori' => $request->kategori,
            'icon' => $request->icon,
            'link' => $request->link,
            'status' => $request->status ?? true,
        ];

// Handle image upload
        if ($request->hasFile('gambar')) {
            // Delete old image if exists
            if ($layanan->gambar && file_exists(public_path('layanan_images/' . $layanan->gambar))) {
                unlink(public_path('layanan_images/' . $layanan->gambar));
            }
            
            $gambar = $request->file('gambar');
            $gambarName = time() . '_' . $gambar->getClientOriginalName();
            // Simpan ke public/layanan_images
            $gambar->move(public_path('layanan_images'), $gambarName);
            $data['gambar'] = $gambarName;
        }

        $layanan->update($data);

        return redirect()->route('admin.layanan.index')->with('success', 'Layanan berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Layanan $layanan)
    {
// Delete image if exists
        if ($layanan->gambar && file_exists(public_path('layanan_images/' . $layanan->gambar))) {
            unlink(public_path('layanan_images/' . $layanan->gambar));
        }
        
        $layanan->delete();
        return redirect()->route('admin.layanan.index')->with('success', 'Layanan berhasil dihapus');
    }
}
