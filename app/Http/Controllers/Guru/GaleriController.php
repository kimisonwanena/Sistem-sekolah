<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Galeri;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class GaleriController extends Controller
{
    public function index()
    {
        $galeris = Galeri::latest()->get();
        return view('guru.galeri.index', compact('galeris'));
    }

    public function create()
    {
        return view('guru.galeri.create');
    }

    public function store(Request $request)
    {
        // Log request information
        Log::info('Galeri store called', [
            'method' => $request->method(),
            'url' => $request->url(),
            'user_id' => auth()->id(),
            'request_data' => $request->except(['_token', 'file']),
        ]);

        // Debug: Check if user is authenticated
        if (!auth()->check()) {
            Log::warning('User not authenticated');
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu');
        }

        $request->validate([
            'judul' => 'required',
            'tipe' => 'required|in:foto,video',
            'file' => 'nullable|file|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'video_url' => 'nullable|url',
            'deskripsi' => 'nullable',
        ]);

        try {
            $data = [
                'judul' => $request->judul,
                'deskripsi' => $request->deskripsi,
                'tipe' => $request->tipe,
                'user_id' => auth()->id(),
            ];

            Log::info('Creating galeri with data', ['data' => $data]);

            if ($request->tipe === 'foto') {
                if ($request->hasFile('file')) {
                    $file = $request->file('file');
                    Log::info('File uploaded', [
                        'original_name' => $file->getClientOriginalName(),
                        'size' => $file->getSize(),
                        'mime' => $file->getMimeType(),
                    ]);
                    
                    $filename = time() . '_' . $file->getClientOriginalName();
                    $path = $file->storeAs('galeri', $filename, 'public');
                    $data['file_path'] = $path;
                    
                    Log::info('File stored at', ['path' => $path]);
                } else {
                    Log::warning('No file uploaded for foto');
                    return back()->with('error', 'File foto wajib diupload')->withInput();
                }
            } elseif ($request->tipe === 'video') {
                $data['video_url'] = $request->video_url;
                $data['file_path'] = null;
            }

            $galeri = Galeri::create($data);
            Log::info('Galeri created successfully', ['id' => $galeri->id]);
            
            return redirect()->route('guru.galeri.index')->with('success', 'Galeri berhasil ditambahkan');
        } catch (\Exception $e) {
            Log::error('Error creating galeri', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage())->withInput();
        }
    }

    public function show(Galeri $galeri)
    {
        return view('guru.galeri.show', compact('galeri'));
    }

    public function edit(Galeri $galeri)
    {
        return view('guru.galeri.edit', compact('galeri'));
    }

    public function update(Request $request, Galeri $galeri)
    {
        $request->validate([
            'judul' => 'required',
            'tipe' => 'required|in:foto,video',
            'file' => 'file|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'video_url' => 'url',
            'deskripsi' => 'nullable',
        ]);

        $data = [
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'tipe' => $request->tipe,
        ];

        if ($request->tipe === 'foto') {
            if ($request->hasFile('file')) {
                // Delete old file
                if ($galeri->file_path && Storage::disk('public')->exists($galeri->file_path)) {
                    Storage::disk('public')->delete($galeri->file_path);
                }
                
                $file = $request->file('file');
                $filename = time() . '_' . $file->getClientOriginalName();
                $path = $file->storeAs('galeri', $filename, 'public');
                $data['file_path'] = $path;
            }
            $data['video_url'] = null;
        } elseif ($request->tipe === 'video') {
            $data['video_url'] = $request->video_url;
            $data['file_path'] = $galeri->file_path;
        }

        $galeri->update($data);
        return redirect()->route('guru.galeri.index')->with('success', 'Galeri berhasil diperbarui');
    }

    public function destroy(Galeri $galeri)
    {
        // Delete file if exists
        if ($galeri->file_path && Storage::disk('public')->exists($galeri->file_path)) {
            Storage::disk('public')->delete($galeri->file_path);
        }
        
        $galeri->delete();
        return redirect()->route('guru.galeri.index')->with('success', 'Galeri berhasil dihapus');
    }
}
