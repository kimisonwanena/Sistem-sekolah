<?php
// Mendefinisikan namespace untuk controller ini (folder Guru)
namespace App\Http\Controllers\Guru;

// Mengimpor Controller dasar dari Laravel
use App\Http\Controllers\Controller;
// Mengimpor model Nilai untuk interaksi dengan tabel nilai
use App\Models\Nilai;
// Mengimpor model Guru untuk interaksi dengan tabel guru
use App\Models\Guru;
// Mengimpor Request untuk menangani input dari pengguna
use Illuminate\Http\Request;

/**
 * NilaiController - Controller untuk mengelola nilai siswa oleh guru
 * Guru dapat menambah, edit, dan hapus nilai untuk mata pelajaran yang diampu
 * Setiap guru hanya bisa melihat dan memodifikasi nilai untuk siswa yang mereka ajar
 */
class NilaiController extends Controller
{
    /**
     * Menampilkan daftar semua nilai yang diinput oleh guru yang login
     * Hanya menampilkan nilai untuk mata pelajaran yang diampu oleh guru tersebut
     * 
     * @return \Illuminate\View\View - View daftar nilai
     */
    public function index()
    {
        // Mengambil data guru berdasarkan user yang login
        $guru = Guru::where('user_id', auth()->id())->first();
        
        // Jika data guru tidak ditemukan, redirect ke dashboard dengan pesan error
        if (!$guru) {
            return redirect()->route('guru.dashboard')->with('error', 'Data guru tidak ditemukan');
        }
        
        // Mengambil nilai-nilai yang diinput oleh guru ini
        // Dengan relasi ke siswa dan mata pelajaran
        $nilais = Nilai::with(['siswa', 'mapel'])->where('guru_id', $guru->id)->get();
        
        // Menampilkan view index dan mengirim data nilais
        return view('guru.nilai.index', compact('nilais'));
    }

    /**
     * Menampilkan halaman form tambah nilai
     * Mengambil data siswa dan mata pelajaran untuk dipilih
     * 
     * @return \Illuminate\View\View - View form tambah nilai
     */
    public function create()
    {
        // Mengambil data guru berdasarkan user yang login
        $guru = Guru::where('user_id', auth()->id())->first();
        
        // Jika data guru tidak ditemukan, redirect dengan pesan error
        if (!$guru) {
            return redirect()->route('guru.dashboard')->with('error', 'Data guru tidak ditemukan');
        }
        
        // Mengambil semua data siswa untuk dropdown
        $siswas = \App\Models\Siswa::all();
        
        // Mengambil semua mata pelajaran
        $mapels = \App\Models\Mapel::all();
        
        // Menampilkan view create dan mengirim data siswas dan mapels
        return view('guru.nilai.create', compact('siswas', 'mapels'));
    }

    /**
     * Menyimpan data nilai baru ke database
     * Nilai dikaitkan dengan guru yang sedang login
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
            'nilai' => 'required|numeric|min:0|max:100',  // Nilai harus angka 0-100
            'jenis' => 'required',  // Jenis nilai wajib dipilih (tugas/uts/uas/uh)
            'semester' => 'required',  // Semester wajib dipilih
        ]);

        // Mengambil data guru berdasarkan user yang login
        $guru = Guru::where('user_id', auth()->id())->first();
        
        // Jika data guru tidak ditemukan, redirect dengan pesan error
        if (!$guru) {
            return redirect()->route('guru.dashboard')->with('error', 'Data guru tidak ditemukan');
        }
        
        // Menyimpan data nilai baru ke database
        Nilai::create([
            'siswa_id' => $request->siswa_id,  // ID siswa
            'mapel_id' => $request->mapel_id,  // ID mata pelajaran
            'guru_id' => $guru->id,  // ID guru yang memberikan nilai
            'nilai' => $request->nilai,  // Nilai numeric
            'jenis' => $request->jenis,  // Jenis nilai
            'semester' => $request->semester,  // Semester
            'keterangan' => $request->keterangan,  // Keterangan opsional
        ]);

        // Redirect ke halaman daftar nilai dengan pesan sukses
        return redirect()->route('guru.nilai.index')->with('success', 'Nilai berhasil ditambahkan');
    }

    /**
     * Menampilkan halaman form edit nilai
     * 
     * @param Nilai $nilai - Objek nilai yang akan diedit
     * @return \Illuminate\View\View - View form edit nilai
     */
    public function edit(Nilai $nilai)
    {
        // Mengambil semua data siswa untuk dropdown
        $siswas = \App\Models\Siswa::all();
        // Mengambil semua mata pelajaran untuk dropdown
        $mapels = \App\Models\Mapel::all();
        
        // Menampilkan view edit dan mengirim data nilai, siswas, dan mapels
        return view('guru.nilai.edit', compact('nilai', 'siswas', 'mapels'));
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
            'siswa_id' => 'required',  // Siswa wajib dipilih
            'mapel_id' => 'required',  // Mata pelajaran wajib dipilih
            'nilai' => 'required|numeric|min:0|max:100',  // Nilai harus angka 0-100
            'jenis' => 'required',  // Jenis nilai wajib dipilih
            'semester' => 'required',  // Semester wajib dipilih
        ]);

        // Update data nilai kecuali token dan method
        $nilai->update($request->except(['_token', '_method']));
        
        // Redirect ke halaman daftar nilai dengan pesan sukses
        return redirect()->route('guru.nilai.index')->with('success', 'Nilai berhasil diperbarui');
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
        return redirect()->route('guru.nilai.index')->with('success', 'Nilai berhasil dihapus');
    }
}
