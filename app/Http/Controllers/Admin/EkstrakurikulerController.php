<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ekstrakurikuler;
use App\Models\Guru;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class EkstrakurikulerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $ekstrakurikulers = Ekstrakurikuler::with('pembimbing')->latest()->get();
        return view('admin.ekstrakurikuler.index', compact('ekstrakurikulers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $gurus = Guru::orderBy('nama', 'asc')->get();
        return view('admin.ekstrakurikuler.create', compact('gurus'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_ekstrakurikuler' => 'required|string|max:255',
            'kategori' => 'required|in:olahraga,seni_musik,seni_rupa',
            'deskripsi' => 'nullable|string',
            'pembimbing_id' => 'nullable|exists:guru,id',
            'hari' => 'nullable|string|max:50',
            'jam_mulai' => 'nullable',
            'jam_selesai' => 'nullable',
            'tempat' => 'nullable|string|max:255',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'link_pendaftaran' => 'nullable|string|max:500',
            'status' => 'nullable|boolean',
        ]);

        $data = [
            'nama_ekstrakurikuler' => $request->nama_ekstrakurikuler,
            'kategori' => $request->kategori,
            'deskripsi' => $request->deskripsi,
            'pembimbing_id' => $request->pembimbing_id,
            'hari' => $request->hari,
            'jam_mulai' => $request->jam_mulai,
            'jam_selesai' => $request->jam_selesai,
            'tempat' => $request->tempat,
            'link_pendaftaran' => $request->link_pendaftaran,
            'status' => $request->status ?? true,
            'user_id' => Auth::id(),
        ];

        // Handle image upload
        if ($request->hasFile('gambar')) {
            $gambar = $request->file('gambar');
            $gambarName = time() . '_' . $gambar->getClientOriginalName();
            // Simpan ke public/ekstrakurikuler_images
            $gambar->move(public_path('ekstrakurikuler_images'), $gambarName);
            $data['gambar'] = $gambarName;
        }

        Ekstrakurikuler::create($data);

        return redirect()->route('admin.ekstrakurikuler.index')->with('success', 'Ekstrakurikuler berhasil ditambahkan');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Ekstrakurikuler $ekstrakurikuler)
    {
        $gurus = Guru::orderBy('nama', 'asc')->get();
        return view('admin.ekstrakurikuler.edit', compact('ekstrakurikuler', 'gurus'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Ekstrakurikuler $ekstrakurikuler)
    {
        $request->validate([
            'nama_ekstrakurikuler' => 'required|string|max:255',
            'kategori' => 'required|in:olahraga,seni_musik,seni_rupa',
            'deskripsi' => 'nullable|string',
            'pembimbing_id' => 'nullable|exists:guru,id',
            'hari' => 'nullable|string|max:50',
            'jam_mulai' => 'nullable',
            'jam_selesai' => 'nullable',
            'tempat' => 'nullable|string|max:255',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'link_pendaftaran' => 'nullable|string|max:500',
            'status' => 'nullable|boolean',
        ]);

        $data = [
            'nama_ekstrakurikuler' => $request->nama_ekstrakurikuler,
            'kategori' => $request->kategori,
            'deskripsi' => $request->deskripsi,
            'pembimbing_id' => $request->pembimbing_id,
            'hari' => $request->hari,
            'jam_mulai' => $request->jam_mulai,
            'jam_selesai' => $request->jam_selesai,
            'tempat' => $request->tempat,
            'link_pendaftaran' => $request->link_pendaftaran,
            'status' => $request->status ?? true,
        ];

        // Handle image upload
        if ($request->hasFile('gambar')) {
            // Delete old image if exists
            if ($ekstrakurikuler->gambar && file_exists(public_path('ekstrakurikuler_images/' . $ekstrakurikuler->gambar))) {
                unlink(public_path('ekstrakurikuler_images/' . $ekstrakurikuler->gambar));
            }
            
            $gambar = $request->file('gambar');
            $gambarName = time() . '_' . $gambar->getClientOriginalName();
            // Simpan ke public/ekstrakurikuler_images
            $gambar->move(public_path('ekstrakurikuler_images'), $gambarName);
            $data['gambar'] = $gambarName;
        }

        $ekstrakurikuler->update($data);

        return redirect()->route('admin.ekstrakurikuler.index')->with('success', 'Ekstrakurikuler berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Ekstrakurikuler $ekstrakurikuler)
    {
        // Delete image if exists
        if ($ekstrakurikuler->gambar && file_exists(public_path('ekstrakurikuler_images/' . $ekstrakurikuler->gambar))) {
            unlink(public_path('ekstrakurikuler_images/' . $ekstrakurikuler->gambar));
        }
        
        $ekstrakurikuler->delete();
        return redirect()->route('admin.ekstrakurikuler.index')->with('success', 'Ekstrakurikuler berhasil dihapus');
    }
}
