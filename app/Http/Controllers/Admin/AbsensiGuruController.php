<?php
// Mendefinisikan namespace untuk controller ini (folder Admin)
namespace App\Http\Controllers\Admin;

// Mengimpor Controller dasar dari Laravel
use App\Http\Controllers\Controller;
// Mengimpor model AbsensiGuru untuk interaksi dengan tabel absensi_guru
use App\Models\AbsensiGuru;
// Mengimpor model Guru untuk interaksi dengan tabel guru
use App\Models\Guru;
// Mengimpor Request untuk menangani input dari pengguna
use Illuminate\Http\Request;

/**
 * AbsensiGuruController - Controller untuk mengelola data absensi guru
 * Menambahkan, melihat, mengedit, dan menghapus data absensi guru
 * Absensi guru mencatat kehadiran guru berdasarkan tanggal dan status
 */
class AbsensiGuruController extends Controller
{
    /**
     * Menampilkan daftar semua absensi guru
     * Dengan relasi ke guru
     * 
     * @return \Illuminate\View\View - View daftar absensi guru
     */
    public function index()
    {
        // Mengambil semua data absensi guru beserta relasi guru
        // Diurutkan dari yang terbaru
        $absensiGurus = AbsensiGuru::with('guru')->latest()->get();
        
        // Menampilkan view index dan mengirim data absensiGurus
        return view('admin.absensi_guru.index', compact('absensiGurus'));
    }

    /**
     * Menampilkan halaman form tambah absensi guru
     * Mengambil data guru untuk dipilih
     * 
     * @return \Illuminate\View\View - View form tambah absensi guru
     */
    public function create()
    {
        // Mengambil semua data guru
        $gurus = Guru::all();
        
        // Menampilkan view create dan mengirim data gurus
        return view('admin.absensi_guru.create', compact('gurus'));
    }

    /**
     * Menyimpan data absensi guru baru ke database
     * 
     * @param Request $request - Data request dari form tambah absensi guru
     * @return \Illuminate\Http\RedirectResponse - Redirect ke halaman daftar dengan pesan sukses
     */
    public function store(Request $request)
    {
        // Validasi input dari form
        $request->validate([
            'guru_id' => 'required|exists:guru,id',  // Guru wajib dipilih dan harus ada di tabel guru
            'tanggal' => 'required|date',  // Tanggal wajib diisi dan format tanggal
            'hari' => 'required',  // Hari wajib diisi (Senin-Minggu)
            'status' => 'required|in:hadir,sakit,izin,alpha',  // Status wajib, pilihan: hadir/sakit/izin/alpha
            'keterangan' => 'nullable|string',  // Keterangan opsional
        ]);

        // Menyimpan data absensi guru baru ke database
        AbsensiGuru::create($request->all());

        // Redirect ke halaman daftar absensi guru dengan pesan sukses
        return redirect()->route('admin.absensi_guru.index')->with('success', 'Absensi Guru berhasil ditambahkan');
    }

    /**
     * Menampilkan halaman detail absensi guru
     * 
     * @param AbsensiGuru $absensiGuru - Objek absensi guru yang akan ditampilkan
     * @return \Illuminate\View\View - View detail absensi guru
     */
    public function show(AbsensiGuru $absensiGuru)
    {
        // Menampilkan view show dan mengirim data absensiGuru
        return view('admin.absensi_guru.show', compact('absensiGuru'));
    }

    /**
     * Menampilkan halaman form edit absensi guru
     * Mengambil data guru untuk dipilih
     * 
     * @param AbsensiGuru $absensiGuru - Objek absensi guru yang akan diedit
     * @return \Illuminate\View\View - View form edit absensi guru
     */
    public function edit(AbsensiGuru $absensiGuru)
    {
        // Mengambil semua data guru
        $gurus = Guru::all();
        
        // Menampilkan view edit dan mengirim data absensiGuru dan gurus
        return view('admin.absensi_guru.edit', compact('absensiGuru', 'gurus'));
    }

    /**
     * Mengupdate data absensi guru di database
     * 
     * @param Request $request form edit
     * @param AbsensiGuru $absensiGuru - Objek absensi - Data request dari guru yang akan diupdate
     * @return \Illuminate\Http\RedirectResponse - Redirect ke halaman daftar dengan pesan sukses
     */
    public function update(Request $request, AbsensiGuru $absensiGuru)
    {
        // Validasi input dari form edit
        $request->validate([
            'guru_id' => 'required|exists:guru,id',  // Guru wajib dipilih
            'tanggal' => 'required|date',  // Tanggal wajib diisi
            'hari' => 'required',  // Hari wajib diisi
            'status' => 'required|in:hadir,sakit,izin,alpha',  // Status wajib
            'keterangan' => 'nullable|string',  // Keterangan opsional
        ]);

        // Update data absensi guru dengan data baru dari request
        $absensiGuru->update($request->all());

        // Redirect ke halaman daftar absensi guru dengan pesan sukses
        return redirect()->route('admin.absensi_guru.index')->with('success', 'Absensi Guru berhasil diperbarui');
    }

    /**
     * Menghapus data absensi guru dari database
     * 
     * @param AbsensiGuru $absensiGuru - Objek absensi guru yang akan dihapus
     * @return \Illuminate\Http\RedirectResponse - Redirect ke halaman daftar dengan pesan sukses
     */
    public function destroy(AbsensiGuru $absensiGuru)
    {
        // Menghapus data absensi guru dari database
        $absensiGuru->delete();

        // Redirect ke halaman daftar absensi guru dengan pesan sukses
        return redirect()->route('admin.absensi_guru.index')->with('success', 'Absensi Guru berhasil dihapus');
    }
}

