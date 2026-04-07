<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\Siswa;
use Illuminate\Http\Request;

class AbsensiController extends Controller
{
    public function index(Request $request)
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
        
        $absensis = Absensi::where('siswa_id', $siswa->id)->orderBy('tanggal', 'desc');
        
        if ($request->bulan) {
            $absensis = $absensis->whereMonth('tanggal', $request->bulan);
        }
        
        $absensis = $absensis->get();
        
        return view('siswa.absensi.index', compact('absensis', 'siswa'));
    }

    public function show(Absensi $absensi)
    {
        $siswa = Siswa::where('user_id', auth()->id())->first();
        
        if (!$siswa) {
            return redirect()->route('siswa.dashboard')->with('error', 'Data siswa tidak ditemukan. Silakan hubungi administrator.');
        }
        
        // Ensure the absensi belongs to the logged in student
        if ($absensi->siswa_id != $siswa->id) {
            return redirect()->route('siswa.absensi.index')->with('error', 'Anda tidak memiliki akses ke absensi ini.');
        }
        
        return view('siswa.absensi.show', compact('absensi'));
    }
}
