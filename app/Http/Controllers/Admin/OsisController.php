<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Osis;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class OsisController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $osis = Osis::orderBy('kategori')->orderBy('urutan')->get();
        return view('admin.osis.index', compact('osis'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.osis.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'jabatan' => 'required|string|max:255',
            'kategori' => 'required|in:pengurus,seksi',
            'status' => 'required|in:aktif,nonaktif',
            'periode' => 'required|integer',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('osis', 'public');
        }

        Osis::create($data);

        return redirect()->route('admin.osis.index')->with('success', 'Data OSIS berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(Osis $osis)
    {
        return view('admin.osis.show', compact('osis'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Osis $osis)
    {
        return view('admin.osis.edit', compact('osis'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Osis $osis)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'jabatan' => 'required|string|max:255',
            'kategori' => 'required|in:pengurus,seksi',
            'status' => 'required|in:aktif,nonaktif',
            'periode' => 'required|integer',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('foto')) {
            // Hapus foto lama jika ada
            if ($osis->foto) {
                Storage::disk('public')->delete($osis->foto);
            }
            $data['foto'] = $request->file('foto')->store('osis', 'public');
        }

        $osis->update($data);

        return redirect()->route('admin.osis.index')->with('success', 'Data OSIS berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Osis $osis)
    {
        if ($osis->foto) {
            Storage::disk('public')->delete($osis->foto);
        }
        
        $osis->delete();

        return redirect()->route('admin.osis.index')->with('success', 'Data OSIS berhasil dihapus');
    }
}
