<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Jadwal;
use App\Models\Siswa;
use Illuminate\Http\Request;

class JadwalController extends Controller
{
    public function index()
    {
        // Mengambil data siswa berdasarkan user yang login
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
        
        // Jika data siswa tidak ditemukan, redirect dengan pesan error
        if (!$siswa) {
            return redirect()->route('siswa.dashboard')->with('error', 'Data siswa tidak ditemukan. Silakan hubungi administrator.');
        }
        
        // Jika siswa belum punya kelas
        if (!$siswa->kelas_id) {
            return view('siswa.jadwal.index', [
                'jadwal' => collect(),
                'siswa' => $siswa,
                'error' => 'Anda belum memiliki kelas. Silakan hubungi administrator.'
            ]);
        }
        
        $jadwal = Jadwal::with(['mapel', 'guru'])->where('kelas_id', $siswa->kelas_id)->get();
        
        return view('siswa.jadwal.index', compact('jadwal', 'siswa'));
    }
}
