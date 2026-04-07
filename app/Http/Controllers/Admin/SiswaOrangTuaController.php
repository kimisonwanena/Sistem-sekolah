<?php
// Mendefinisikan namespace untuk controller ini (folder Admin)
namespace App\Http\Controllers\Admin;

// Mengimpor Controller dasar dari Laravel
use App\Http\Controllers\Controller;
// Mengimpor model Siswa untuk interaksi dengan tabel siswa
use App\Models\Siswa;

/**
 * SiswaOrangTuaController - Controller untuk mengelola data orang tua/wali siswa
 * Menampilkan dan mengelola data orang tua (ayah dan ibu) siswa
 */
class SiswaOrangTuaController extends Controller
{
    /**
     * Menampilkan daftar data orang tua/wali semua siswa
     * 
     * @return \Illuminate\View\View - View daftar orang tua siswa
     */
    public function index()
    {
        // Mengambil semua data siswa dengan relasi kelas
        $siswas = Siswa::with('kelas')->get();
        
        // Menampilkan view index dan mengirim data siswas
        return view('admin.siswa.orang_tua', compact('siswas'));
    }
}
