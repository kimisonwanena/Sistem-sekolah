<?php
// Mendefinisikan namespace untuk controller ini (folder Admin)
namespace App\Http\Controllers\Admin;

// Mengimpor Controller dasar dari Laravel
use App\Http\Controllers\Controller;
// Mengimpor model Nilai untuk interaksi dengan tabel nilai
use App\Models\Nilai;
// Mengimpor Request untuk menangani input dari pengguna
use Illuminate\Http\Request;

/**
 * NilaiController - Controller untuk mengelola data nilai siswa
 * Menambahkan, melihat, mengedit, dan menghapus nilai siswa
 * Nilai menghubungkan siswa dengan mata pelajaran dan guru
 */
class NilaiController extends Controller
{
    /**
     * Menampilkan daftar semua nilai
     * Dengan relasi ke siswa, mata pelajaran, dan guru
     * 
     * @return \Illuminate\View\View - View daftar nilai
     */
    public function index()
    {
        // Mengambil semua data nilai beserta relasi siswa, mapel, dan guru
        $nilais = Nilai::with(['siswa', 'mapel', 'guru'])->get();
        
        // Menampilkan view index dan mengirim data nilais
        return view('admin.nilai.index', compact('nilais'));
    }

    /**
     * Menampilkan halaman form tambah nilai
     * Mengambil data siswa, mata pelajaran, dan guru untuk dipilih
     * 
     * @return \Illuminate\View\View - View form tambah nilai
     */
    public function create()
    {
        // Mengambil semua data siswa beserta relasi kelas
        $siswa = \App\Models\Siswa::with('kelas')->get();
        
        // Mengambil semua data mata pelajaran
        $mapel = \App\Models\Mapel::all();
        
        // Mengambil semua data guru beserta relasi mata pelajaran
        $guru = \App\Models\Guru::with('mapel')->get();
        
        // Menampilkan view create dan mengirim data siswa, mapel, guru
        return view('admin.nilai.create', compact('siswa', 'mapel', 'guru'));
    }

    /**
     * Menyimpan data nilai baru ke database
     * 
     * @param Request $request - Data request dari form tambah nilai
     * @return \Illuminate\Http\RedirectResponse - Redirect ke halaman daftar dengan pesan sukses
     */
    public function store(Request $request)
    {
        // Validasi input dari form
        $request->validate([
            'siswa_id' => 'required',  // Siswa wajib dipilih
            'mapel_id' => 'required',  // Mata pelajaran wajib dipilih
            'guru_id' => 'required',  // Guru wajib dipilih
            'nilai' => 'required|Numeric|min:0|max:100',  // Nilai wajib, angka 0-100
            'jenis' => 'required',  // Jenis nilai wajib (tugas/UTS/UAS/dll)
            'semester' => 'required',  // Semester wajib (Gasal/Ganjil)
        ]);

        // Menyimpan data nilai ke database
        Nilai::create($request->all());

        // Redirect ke halaman daftar nilai dengan pesan sukses
        return redirect()->route('admin.nilai.index')->with('success', 'Nilai berhasil ditambahkan');
    }

    /**
     * Menampilkan halaman detail nilai
     * 
     * @param Nilai $nilai - Objek nilai yang akan ditampilkan
     * @return \Illuminate\View\View - View detail nilai
     */
    public function show(Nilai $nilai)
    {
        // Menampilkan view show dan mengirim data nilai
        return view('admin.nilai.show', compact('nilai'));
    }

    /**
     * Menampilkan halaman form edit nilai
     * Mengambil data siswa, mata pelajaran, dan guru untuk dipilih
     * 
     * @param Nilai $nilai - Objek nilai yang akan diedit
     * @return \Illuminate\View\View - View form edit nilai
     */
    public function edit(Nilai $nilai)
    {
        // Mengambil semua data siswa beserta relasi kelas
        $siswa = \App\Models\Siswa::with('kelas')->get();
        
        // Mengambil semua data mata pelajaran
        $mapel = \App\Models\Mapel::all();
        
        // Mengambil semua data guru beserta relasi mata pelajaran
        $guru = \App\Models\Guru::with('mapel')->get();
        
        // Menampilkan view edit dan mengirim data nilai, siswa, mapel, guru
        return view('admin.nilai.edit', compact('nilai', 'siswa', 'mapel', 'guru'));
    }

    /**
     * Mengupdate data nilai di database
     * 
     * @param Request $request - Data request dari form edit
     * @param Nilai $nilai - Objek nilai yang akan diupdate
     * @return \Illuminate\Http\RedirectResponse - Redirect ke halaman daftar dengan pesan sukses
     */
    public function update(Request $request, Nilai $nilai)
    {
        // Validasi input dari form edit
        $request->validate([
            'nilai' => 'required|Numeric|min:0|max:100',  // Nilai wajib, angka 0-100
        ]);

        // Update data nilai dengan data baru dari request
        $nilai->update($request->all());

        // Redirect ke halaman daftar nilai dengan pesan sukses
        return redirect()->route('admin.nilai.index')->with('success', 'Nilai berhasil diperbarui');
    }

    /**
     * Menghapus data nilai dari database
     * 
     * @param Nilai $nilai - Objek nilai yang akan dihapus
     * @return \Illuminate\Http\RedirectResponse - Redirect ke halaman daftar dengan pesan sukses
     */
    public function destroy(Nilai $nilai)
    {
        // Menghapus data nilai dari database
        $nilai->delete();

        // Redirect ke halaman daftar nilai dengan pesan sukses
        return redirect()->route('admin.nilai.index')->with('success', 'Nilai berhasil dihapus');
    }
}
