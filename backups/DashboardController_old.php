<?php
// Mendefinisikan namespace untuk controller ini (folder Admin)
namespace App\Http\Controllers\Admin;

// Mengimpor Controller dasar dari Laravel
use App\Http\Controllers\Controller;
// Mengimpor model Siswa untuk mengambil data siswa dari database
use App\Models\Siswa;
// Mengimpor model Guru untuk mengambil data guru dari database
use App\Models\Guru;
// Mengimpor model Kelas untuk mengambil data kelas dari database
use App\Models\Kelas;
// Mengimpor model Mapel untuk mengambil data mata pelajaran dari database
use App\Models\Mapel;
// Mengimpor model Jadwal untuk mengambil data jadwal dari database
use App\Models\Jadwal;
// Mengimpor model Nilai untuk mengambil data nilai dari database
use App\Models\Nilai;
// Mengimpor model Absensi untuk mengambil data absensi dari database
use App\Models\Absensi;
// Mengimpor model Pengumuman untuk mengambil data pengumuman dari database
use App\Models\Pengumuman;
// Mengimpor model PpdbRegistration untuk mengambil data PPDB dari database
use App\Models\PpdbRegistration;
// Mengimpor model Galeri untuk mengambil data galeri dari database
use App\Models\Galeri;
// Mengimpor model StrukturOrganisasi untuk mengambil data struktur organisasi
use App\Models\StrukturOrganisasi;
// Mengimpor model Fasilitas untuk mengambil data fasilitas
use App\Models\Fasilitas;
// Mengimpor Request untuk menangani input dari pengguna
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * DashboardController - Controller untuk halaman dashboard admin
 * Menampilkan statistik dan informasi penting untuk administrator sekolah
 */
class DashboardController extends Controller
{
    /**
     * Menampilkan halaman dashboard admin
     * Mengambil data statistik seperti jumlah siswa, guru, kelas, mapel, jadwal
     * Dan menampilkan pengumuman terbaru
     * 
     * @return \Illuminate\View\View - View dashboard admin dengan data statistik
     */
    public function index()
    {
        // Menghitung total jumlah siswa yang terdaftar di sistem
        $total_siswa = Siswa::count();
        
        // Menghitung total jumlah guru yang terdaftar di sistem
        $total_guru = Guru::count();
        
        // Menghitung total jumlah kelas yang tersedia
        $total_kelas = Kelas::count();
        
        // Menghitung total jumlah mata pelajaran yang ada
        $total_mapel = Mapel::count();
        
        // Menghitung total jumlah jadwal yang terdefinisi
        $total_jadwal = Jadwal::count();
        
        // Menghitung total jumlah PPDB yang terdaftar
        $total_ppdb = PpdbRegistration::count();
        
        // Menghitung total jumlah pengumuman
        $total_pengumuman = Pengumuman::count();
        
        // Menghitung total jumlah galeri
        $total_galeri = Galeri::count();
        
        // Menghitung total jumlah struktur organisasi
        $total_struktur_organisasi = StrukturOrganisasi::count();
        
        // Menghitung total jumlah fasilitas
        $total_fasilitas = Fasilitas::count();
        
// Data untuk Charts - Siswa per Kelas (Pie Chart)
// Siswa per Kelas IPA/IPS (Pie Chart) - Pisah jurusan
        $ipaKelas = Kelas::where('kategori', 'IPA')->pluck('id');
        $ipsKelas = Kelas::where('kategori', 'IPS')->pluck('id');
        
        $siswaIPA = Siswa::whereIn('kelas_id', $ipaKelas)->count();
        $siswaIPS = Siswa::whereIn('kelas_id', $ipsKelas)->count();
        $siswaLain = Siswa::whereNotIn('kelas_id', $ipaKelas)->whereNotIn('kelas_id', $ipsKelas)->count();
        
        $siswaPerKelas = [
            'VII-IX IPA' => $siswaIPA,
            'VII-IX IPS' => $siswaIPS,
            'Lainnya' => $siswaLain,
        ];

        // Jadwal per jurusan
        $jadwalIPA = Jadwal::whereHas('kelas', function($q) { $q->where('kategori', 'IPA'); })->count();
        $jadwalIPS = Jadwal::whereHas('kelas', function($q) { $q->where('kategori', 'IPS'); })->count();

        // Absensi Bulanan (Bar Chart)
        $absensiBulanan = Absensi::selectRaw('MONTHNAME(created_at) as bulan, COUNT(*) as total')
            ->groupBy('bulan')
            ->orderByRaw('MIN(created_at)')
            ->limit(6)
            ->get()
            ->pluck('total', 'bulan')
            ->toArray();

        // PPDB Status (Doughnut Chart)
        $ppdbStatus = PpdbRegistration::selectRaw('status, COUNT(*) as jumlah')
            ->groupBy('status')
            ->get()
            ->pluck('jumlah', 'status')
            ->toArray();

        // Mengambil 5 pengumuman terbaru untuk ditampilkan di dashboard
        $pengumuman_terbaru = Pengumuman::latest()->take(5)->get();
        
        // Menampilkan view dashboard admin dan mengirim semua data statistik + chart data
        return view('admin.dashboard', compact(
            'total_siswa', 'total_guru', 'total_kelas', 'total_mapel', 'total_jadwal', 
            'total_ppdb', 'total_pengumuman', 'total_galeri', 'total_struktur_organisasi', 
            'total_fasilitas', 'pengumuman_terbaru', 'siswaPerKelas', 'absensiBulanan', 'ppdbStatus'
        ));
    }
}

