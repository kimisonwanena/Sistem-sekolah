<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Mapel;
use App\Models\Materi;
use App\Models\Siswa;
use Illuminate\Http\Request;

class MateriController extends Controller
{
    public function index(Request $request)
    {
        // Ambil data siswa untuk menampilkan info
        $siswa = Siswa::where('user_id', auth()->id())->first();
        
        // Jika siswa tidak ditemukan, coba cari berdasarkan nama user
        if (!$siswa) {
            $user = auth()->user();
            $siswa = Siswa::where('nama', $user->name)->first();
            
            // Jika ditemukan, update user_id
            if ($siswa && !$siswa->user_id) {
                $siswa->update(['user_id' => $user->id]);
            }
        }
        
        // Tampilkan semua materi dari guru dan admin
        $materis = Materi::with(['mapel', 'user'])
            ->latest()
            ->get();

        return view('siswa.materi.index', compact('materis', 'siswa'));
    }

    public function show(Materi $materi)
    {
        return view('siswa.materi.show', compact('materi'));
    }

    public function download(Materi $materi)
    {
        return response()->download(storage_path('app/public/' . $materi->file_path), $materi->file_name);
    }
}
