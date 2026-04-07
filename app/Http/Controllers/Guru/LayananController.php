<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Layanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LayananController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $layanans = Layanan::latest()->get();
        return view('guru.layanan.index', compact('layanans'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('guru.layanan.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_layanan' => 'required',
            'deskripsi' => 'nullable',
            'kategori' => 'required|in:digital,siswa,ekstrakurikuler',
            'icon' => 'nullable',
            'link' => 'nullable|url',
            'status' => 'nullable|boolean',
        ]);

        Layanan::create([
            'nama_layanan' => $request->nama_layanan,
            'deskripsi' => $request->deskripsi,
            'kategori' => $request->kategori,
            'icon' => $request->icon,
            'link' => $request->link,
            'status' => $request->status ?? true,
            'user_id' => Auth::id(),
        ]);

        return redirect()->route('guru.layanan.index')->with('success', 'Layanan berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(Layanan $layanan)
    {
        return view('guru.layanan.show', compact('layanan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Layanan $layanan)
    {
        return view('guru.layanan.edit', compact('layanan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Layanan $layanan)
    {
        $request->validate([
            'nama_layanan' => 'required',
            'deskripsi' => 'nullable',
            'kategori' => 'required|in:digital,siswa,ekstrakurikuler',
            'icon' => 'nullable',
            'link' => 'nullable|url',
            'status' => 'nullable|boolean',
        ]);

        $layanan->update([
            'nama_layanan' => $request->nama_layanan,
            'deskripsi' => $request->deskripsi,
            'kategori' => $request->kategori,
            'icon' => $request->icon,
            'link' => $request->link,
            'status' => $request->status ?? true,
        ]);

        return redirect()->route('guru.layanan.index')->with('success', 'Layanan berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Layanan $layanan)
    {
        $layanan->delete();
        return redirect()->route('guru.layanan.index')->with('success', 'Layanan berhasil dihapus');
    }
}
