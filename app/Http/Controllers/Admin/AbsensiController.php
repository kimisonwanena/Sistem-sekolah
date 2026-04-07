<?php
// Mendefinisikan namespace untuk controller ini (folder Admin)
namespace App\Http\Controllers\Admin;

// Mengimpor Controller dasar dari Laravel
use App\Http\Controllers\Controller;
// Mengimpor model Absensi untuk interaksi dengan tabel absensi
use App\Models\Absensi;
// Mengimpor model Siswa untuk interaksi dengan tabel siswa
use App\Models\Siswa;
// Mengimpor Request untuk menangani input dari pengguna
use Illuminate\Http\Request;

/**
 * AbsensiController - Controller untuk mengelola data absensi siswa
 * Menambahkan, melihat, mengedit, dan menghapus data absensi
 * Absensi mencatat kehadiran siswa berdasarkan tanggal dan status
 */
class AbsensiController extends Controller
{
    /**
     * Menampilkan daftar semua absensi
     * Dengan relasi ke siswa dan jadwal
     * 
     * @return \Illuminate\View\View - View daftar absensi
     */
    public function index()
    {
        // Mengambil semua data absensi beserta relasi siswa dan jadwal
        // Diurutkan dari yang terbaru
        $absensis = Absensi::with(['siswa', 'jadwal'])->latest()->get();
        
        // Menampilkan view index dan mengirim data absensis
        return view('admin.absensi.index', compact('absensis'));
    }

    /**
     * Menampilkan halaman form tambah absensi
     * Mengambil data siswa untuk dipilih
     * 
     * @return \Illuminate\View\View - View form tambah absensi
     */
    public function create()
    {
        // Mengambil semua data siswa beserta relasi kelas
        $siswas = Siswa::with('kelas')->get();
        
        // Menampilkan view create dan mengirim data siswas
        return view('admin.absensi.create', compact('siswas'));
    }

    /**
     * Menyimpan data absensi baru ke database
     * 
     * @param Request $request - Data request dari form tambah absensi
     * @return \Illuminate\Http\RedirectResponse - Redirect ke halaman daftar dengan pesan sukses
     */
    public function store(Request $request)
    {
        // Validasi input dari form
        $request->validate([
            'siswa_id' => 'required|exists:siswa,id',  // Siswa wajib dipilih dan harus ada di tabel siswa
            'tanggal' => 'required|date',  // Tanggal wajib diisi dan format tanggal
            'hari' => 'required',  // Hari wajib diisi (Senin-Minggu)
            'status' => 'required|in:hadir,sakit,izin,alpha',  // Status wajib, pilihan: hadir/sakit/izin/alpha
            'keterangan' => 'nullable|string',  // Keterangan opsional
        ]);

        // Menyimpan data absensi baru ke database
        Absensi::create($request->all());

        // Redirect ke halaman daftar absensi dengan pesan sukses
        return redirect()->route('admin.absensi.index')->with('success', 'Absensi berhasil ditambahkan');
    }

    /**
     * Menampilkan halaman detail absensi
     * 
     * @param Absensi $absensi - Objek absensi yang akan ditampilkan
     * @return \Illuminate\View\View - View detail absensi
     */
    public function show(Absensi $absensi)
    {
        // Menampilkan view show dan mengirim data absensi
        return view('admin.absensi.show', compact('absensi'));
    }

    /**
     * Menampilkan halaman form edit absensi
     * Mengambil data siswa untuk dipilih
     * 
     * @param Absensi $absensi - Objek absensi yang akan diedit
     * @return \Illuminate\View\View - View form edit absensi
     */
    public function edit(Absensi $absensi)
    {
        // Mengambil semua data siswa beserta relasi kelas
        $siswas = Siswa::with('kelas')->get();
        
        // Menampilkan view edit dan mengirim data absensi dan siswas
        return view('admin.absensi.edit', compact('absensi', 'siswas'));
    }

    /**
     * Mengupdate data absensi di database
     * 
     * @param Request $request - Data request dari form edit
     * @param Absensi $absensi - Objek absensi yang akan diupdate
     * @return \Illuminate\Http\RedirectResponse - Redirect ke halaman daftar dengan pesan sukses
     */
    public function update(Request $request, Absensi $absensi)
    {
        // Validasi input dari form edit
        $request->validate([
            'siswa_id' => 'required|exists:siswa,id',  // Siswa wajib dipilih
            'tanggal' => 'required|date',  // Tanggal wajib diisi
            'hari' => 'required',  // Hari wajib diisi
            'status' => 'required|in:hadir,sakit,izin,alpha',  // Status wajib
            'keterangan' => 'nullable|string',  // Keterangan opsional
        ]);

        // Update data absensi dengan data baru dari request
        $absensi->update($request->all());

        // Redirect ke halaman daftar absensi dengan pesan sukses
        return redirect()->route('admin.absensi.index')->with('success', 'Absensi berhasil diperbarui');
    }

    /**
     * Menghapus data absensi dari database
     * 
     * @param Absensi $absensi - Objek absensi yang akan dihapus
     * @return \Illuminate\Http\RedirectResponse - Redirect ke halaman daftar dengan pesan sukses
     */
    public function destroy(Absensi $absensi)
    {
        // Menghapus data absensi dari database
        $absensi->delete();

        // Redirect ke halaman daftar absensi dengan pesan sukses
        return redirect()->route('admin.absensi.index')->with('success', 'Absensi berhasil dihapus');
    }
}
