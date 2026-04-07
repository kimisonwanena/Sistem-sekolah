<?php
// DashboardController Lama - Versi Sederhana (Dipulihkan)
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use App\Models\Guru;
use App\Models\Kelas;
use App\Models\PpdbRegistration;
use App\Models\Pengumuman;
use App\Models\Galeri;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Menampilkan dashboard admin versi lama (sederhana)
     */
    public function index()
    {
        $total_siswa = Siswa::count();
        $total_guru = Guru::count();
        $total_kelas = Kelas::count();
        $total_ppdb = PpdbRegistration::count();
        $total_pengumuman = Pengumuman::count();
        $total_galeri = Galeri::count();
        
        // Data for pie chart: Siswa per kelas (fixed column name)
        $siswaPerKelas = Siswa::select('kelas.nama', \DB::raw('count(siswa.id) as count'))
            ->leftJoin('kelas', 'siswa.kelas_id', '=', 'kelas.id')
            ->groupBy('kelas.nama')
            ->pluck('count', 'kelas.nama')
            ->toArray();
        
        // Pengumuman terbaru (hanya 5 terakhir)
        $pengumuman_terbaru = Pengumuman::latest()->take(5)->get();
        
        return view('admin.dashboard', compact(
            'total_siswa', 'total_guru', 'total_kelas', 
            'total_ppdb', 'total_pengumuman', 'total_galeri',
            'pengumuman_terbaru', 'siswaPerKelas'
        ));
    }
}
?>

