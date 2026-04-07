<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StrukturOrganisasi;
use Illuminate\Http\Request;

class StrukturOrganisasiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $strukturOrganisasis = StrukturOrganisasi::orderBy('kategori')->orderBy('urutan')->get();
        return view('admin.struktur_organisasi.index', compact('strukturOrganisasis'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.struktur_organisasi.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'jabatan' => 'required|string|max:255',
            'nip' => 'nullable|string|max:50',
            'deskripsi' => 'nullable|string',
            'urutan' => 'required|integer|min:0',
            'kategori' => 'required|in:kepala_sekolah,wakasek,guru,tu,lainnya',
            'status' => 'boolean',
        ]);

        StrukturOrganisasi::create($validated);

        return redirect()->route('admin.struktur_organisasi.index')
            ->with('success', 'Data struktur organisasi berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(StrukturOrganisasi $strukturOrganisasi)
    {
        return view('admin.struktur_organisasi.show', compact('strukturOrganisasi'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(StrukturOrganisasi $strukturOrganisasi)
    {
        return view('admin.struktur_organisasi.edit', compact('strukturOrganisasi'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, StrukturOrganisasi $strukturOrganisasi)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'jabatan' => 'required|string|max:255',
            'nip' => 'nullable|string|max:50',
            'deskripsi' => 'nullable|string',
            'urutan' => 'required|integer|min:0',
            'kategori' => 'required|in:kepala_sekolah,wakasek,guru,tu,lainnya',
            'status' => 'boolean',
        ]);

        $strukturOrganisasi->update($validated);

        return redirect()->route('admin.struktur_organisasi.index')
            ->with('success', 'Data struktur organisasi berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(StrukturOrganisasi $strukturOrganisasi)
    {
        $strukturOrganisasi->delete();

        return redirect()->route('admin.struktur_organisasi.index')
            ->with('success', 'Data struktur organisasi berhasil dihapus!');
    }
}

