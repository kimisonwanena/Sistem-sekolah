<?php
// Mendefinisikan namespace untuk controller ini (folder Guru)
namespace App\Http\Controllers\Guru;

// Mengimpor Controller dasar dari Laravel
use App\Http\Controllers\Controller;
// Mengimpor model AbsensiGuru untuk interaksi dengan tabel absensi_guru
use App\Models\AbsensiGuru;
// Mengimpor model Guru untuk interaksi dengan tabel guru
use App\Models\Guru;
// Mengimpor Request untuk menangani input dari pengguna
use Illuminate\Http\Request;

/**
 * AbsensiGuruController - Controller untuk mengelola data absensi guru di dashboard guru
 * Guru dapat melihat absensi kehadiran mereka sendiri
 */
class AbsensiGuruController extends Controller
{
    /**
     * Menampilkan daftar absensi guru yang sedang login
     * 
     * @return \Illuminate\View\View - View daftar absensi guru
     */
    public function index(Request $request)
    {
        // Mengambil data guru yang sedang login
        $guru = Guru::where('user_id', auth()->id())->first();
        
        if (!$guru) {
            return redirect()->route('guru.dashboard')->with('error', 'Data guru tidak ditemukan');
        }
        
        // Mengambil absensi guru dengan filter tanggal
        $query = AbsensiGuru::where('guru_id', $guru->id);
        
        // Filter berdasarkan tanggal jika ada
        if ($request->tanggal_awal && $request->tanggal_akhir) {
            $query->whereBetween('tanggal', [$request->tanggal_awal, $request->tanggal_akhir]);
        } elseif ($request->bulan) {
            $query->whereMonth('tanggal', date('m', strtotime($request->bulan)))
                  ->whereYear('tanggal', date('Y', strtotime($request->bulan)));
        } else {
            // Default: bulan ini
            $query->whereMonth('tanggal', date('m'))
                  ->whereYear('tanggal', date('Y'));
        }
        
        $absensiGurus = $query->orderBy('tanggal', 'desc')->get();
        
        // Hitung statistik
        $totalHadir = $absensiGurus->where('status', 'hadir')->count();
        $totalSakit = $absensiGurus->where('status', 'sakit')->count();
        $totalIzin = $absensiGurus->where('status', 'izin')->count();
        $totalAlpha = $absensiGurus->where('status', 'alpha')->count();
        
        return view('guru.absensi_guru.index', compact(
            'absensiGurus', 
            'guru',
            'totalHadir',
            'totalSakit',
            'totalIzin',
            'totalAlpha'
        ));
    }

    /**
     * Menampilkan halaman detail absensi guru
     * 
     * @param AbsensiGuru $absensiGuru - Objek absensi guru yang akan ditampilkan
     * @return \Illuminate\View\View - View detail absensi guru
     */
    public function show(AbsensiGuru $absensiGuru)
    {
        // Verifikasi bahwa absensi ini milik guru yang login
        $guru = Guru::where('user_id', auth()->id())->first();
        
        if (!$guru || $absensiGuru->guru_id !== $guru->id) {
            return redirect()->route('guru.absensi_guru.index')->with('error', 'Akses ditolak');
        }
        
        return view('guru.absensi_guru.show', compact('absensiGuru'));
    }
}

