<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Pengumuman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PengumumanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pengumumans = Pengumuman::latest()->get();
        return view('guru.pengumuman.index', compact('pengumumans'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('guru.pengumuman.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required',
            'isi' => 'required',
            'tgl_post' => 'required|date',
            'status' => 'required|in:published,draft',
            'tipe_file' => 'nullable|in:foto,video',
            'file' => 'required_if:tipe_file,foto|file|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'video_url' => 'required_if:tipe_file,video|url|nullable',
        ]);

        $data = [
            'judul' => $request->judul,
            'isi' => $request->isi,
            'tgl_post' => $request->tgl_post,
            'status' => $request->status,
            'user_id' => Auth::id(),
            'author' => Auth::user()->name,
            'tipe_file' => $request->tipe_file,
        ];

        // Handle file upload
        if ($request->tipe_file === 'foto') {
            if ($request->hasFile('file')) {
                $file = $request->file('file');
                $filename = time() . '_' . $file->getClientOriginalName();
                $path = $file->storeAs('berita', $filename, 'public');
                $data['file_path'] = $path;
            }
        } elseif ($request->tipe_file === 'video') {
            $data['video_url'] = $request->video_url;
            $data['file_path'] = null;
        }

        Pengumuman::create($data);

        return redirect()->route('guru.pengumuman.index')->with('success', 'Berita berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(Pengumuman $pengumuman)
    {
        return view('guru.pengumuman.show', compact('pengumuman'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Pengumuman $pengumuman)
    {
        return view('guru.pengumuman.edit', compact('pengumuman'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Pengumuman $pengumuman)
    {
        $request->validate([
            'judul' => 'required',
            'isi' => 'required',
            'tgl_post' => 'required|date',
            'status' => 'required|in:published,draft',
            'tipe_file' => 'nullable|in:foto,video',
            'file' => 'file|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'video_url' => 'url|nullable',
        ]);

        $data = [
            'judul' => $request->judul,
            'isi' => $request->isi,
            'tgl_post' => $request->tgl_post,
            'status' => $request->status,
            'tipe_file' => $request->tipe_file,
        ];

        // Handle file upload
        if ($request->tipe_file === 'foto') {
            if ($request->hasFile('file')) {
                // Delete old file
                if ($pengumuman->file_path && Storage::disk('public')->exists($pengumuman->file_path)) {
                    Storage::disk('public')->delete($pengumuman->file_path);
                }
                
                $file = $request->file('file');
                $filename = time() . '_' . $file->getClientOriginalName();
                $path = $file->storeAs('berita', $filename, 'public');
                $data['file_path'] = $path;
            }
            $data['video_url'] = null;
        } elseif ($request->tipe_file === 'video') {
            $data['video_url'] = $request->video_url;
            $data['file_path'] = $pengumuman->file_path;
        } else {
            $data['file_path'] = null;
            $data['video_url'] = null;
        }

        $pengumuman->update($data);

        return redirect()->route('guru.pengumuman.index')->with('success', 'Berita berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pengumuman $pengumuman)
    {
        // Delete file if exists
        if ($pengumuman->file_path && Storage::disk('public')->exists($pengumuman->file_path)) {
            Storage::disk('public')->delete($pengumuman->file_path);
        }
        
        $pengumuman->delete();
        return redirect()->route('guru.pengumuman.index')->with('success', 'Berita berhasil dihapus');
    }
}
