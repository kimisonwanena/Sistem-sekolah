<?php
// Mendefinisikan namespace untuk controller ini (folder Guru)
namespace App\Http\Controllers\Guru;

// Mengimpor Controller dasar dari Laravel
use App\Http\Controllers\Controller;
// Mengimpor Request untuk menangani input dari pengguna
use Illuminate\Http\Request;
// Mengimpor model Guru untuk mengambil data guru
use App\Models\Guru;
// Mengimpor model AbsensiGuru untuk mengambil data absensi guru
use App\Models\AbsensiGuru;
// Mengimpor model StrukturOrganisasi untuk mengambil data struktur organisasi
use App\Models\StrukturOrganisasi;
// Mengimpor model Fasilitas untuk mengambil data fasilitas
use App\Models\Fasilitas;

/**
 * DashboardController - Controller untuk dashboard halaman guru
 * Menampilkan halaman utama setelah guru login
 * Menampilkan statistik dan informasi penting untuk guru
 */
class DashboardController extends Controller
{
    /**
     * Menampilkan halaman dashboard guru
     * Halaman utama yang dilihat guru setelah login
     * Menampilkan informasi seperti jadwal mengajar, statistik siswa, dll
     * 
     * @return \Illuminate\View\View - View dashboard guru
     */
    public function index()
    {
        // Mengambil data guru yang sedang login
        $guru = Guru::where('user_id', auth()->id())->first();
        
        $absensiGurus = collect([]);
        $totalHadir = 0;
        $totalSakit = 0;
        $totalIzin = 0;
        $totalAlpha = 0;
        
        // Jika data guru ditemukan, ambil data absensinya
        if ($guru) {
            // Ambil semua absensi guru (tanpa filter bulan)
            $absensiGurus = AbsensiGuru::where('guru_id', $guru->id)
                ->orderBy('tanggal', 'desc')
                ->get();
            
            // Hitung statistik
            $totalHadir = $absensiGurus->where('status', 'hadir')->count();
            $totalSakit = $absensiGurus->where('status', 'sakit')->count();
            $totalIzin = $absensiGurus->where('status', 'izin')->count();
            $totalAlpha = $absensiGurus->where('status', 'alpha')->count();
        }
        
        // Menghitung total struktur organisasi dan fasilitas
        $total_struktur_organisasi = StrukturOrganisasi::count();
        $total_fasilitas = Fasilitas::count();
        
        // Menampilkan view dashboard guru dengan data absensi dan statistik
        return view('guru.dashboard', compact(
            'guru',
            'absensiGurus',
            'totalHadir',
            'totalSakit',
            'totalIzin',
            'totalAlpha',
            'total_struktur_organisasi',
            'total_fasilitas'
        ));
    }
}

