<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mpk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MpkController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $mpk = Mpk::orderBy('urutan')->get();
        return view('admin.mpk.index', compact('mpk'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.mpk.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'jabatan' => 'required|string|max:255',
            'kelas' => 'nullable|string|max:50',
            'status' => 'required|in:aktif,nonaktif',
            'periode' => 'required|integer',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('mpk', 'public');
        }

        Mpk::create($data);

        return redirect()->route('admin.mpk.index')->with('success', 'Data MPK berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(Mpk $mpk)
    {
        return view('admin.mpk.show', compact('mpk'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Mpk $mpk)
    {
        return view('admin.mpk.edit', compact('mpk'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Mpk $mpk)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'jabatan' => 'required|string|max:255',
            'kelas' => 'nullable|string|max:50',
            'status' => 'required|in:aktif,nonaktif',
            'periode' => 'required|integer',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('foto')) {
            if ($mpk->foto) {
                Storage::disk('public')->delete($mpk->foto);
            }
            $data['foto'] = $request->file('foto')->store('mpk', 'public');
        }

        $mpk->update($data);

        return redirect()->route('admin.mpk.index')->with('success', 'Data MPK berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Mpk $mpk)
    {
        if ($mpk->foto) {
            Storage::disk('public')->delete($mpk->foto);
        }
        
        $mpk->delete();

        return redirect()->route('admin.mpk.index')->with('success', 'Data MPK berhasil dihapus');
    }
}
