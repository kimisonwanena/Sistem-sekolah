<?php
// Mendefinisikan namespace untuk controller ini (folder Admin)
namespace App\Http\Controllers\Admin;

// Mengimpor Controller dasar dari Laravel
use App\Http\Controllers\Controller;
// Mengimpor model Kelas untuk interaksi dengan tabel kelas
use App\Models\Kelas;
// Mengimpor Request untuk menangani input dari pengguna
use Illuminate\Http\Request;

/**
 * KelasController - Controller untuk mengelola data kelas
 * Menambahkan, melihat, mengedit, dan menghapus data kelas
 * Setiap kelas memiliki walikelas (guru kelas)
 */
class KelasController extends Controller
{
    /**
     * Menampilkan daftar semua kelas
     * Dengan relasi ke walikelas (guru kelas)
     * 
     * @return \Illuminate\View\View - View daftar kelas
     */
    public function index()
    {
        // Mengambil semua data kelas beserta relasi walikelas
        $kelas = Kelas::with('walikelas')->get();
        
        // Menampilkan view index dan mengirim data kelas
        return view('admin.kelas.index', compact('kelas'));
    }

    /**
     * Menampilkan halaman form tambah kelas
     * Mengambil data guru untuk dipilih sebagai walikelas
     * 
     * @return \Illuminate\View\View - View form tambah kelas
     */
    public function create()
    {
        // Mengambil semua data guru untuk dropdown walikelas
        $gurus = \App\Models\Guru::all();
        
        // Menampilkan view create dan mengirim data gurus
        return view('admin.kelas.create', compact('gurus'));
    }

    /**
     * Menyimpan data kelas baru ke database
     * 
     * @param Request $request - Data request dari form tambah kelas
     * @return \Illuminate\Http\RedirectResponse - Redirect ke halaman daftar dengan pesan sukses
     */
    public function store(Request $request)
    {
        // Validasi input dari form
        $request->validate([
            'nama' => 'required',  // Nama kelas wajib diisi
            'tingkat' => 'required',  // Tingkat kelas wajib diisi (misal: VII, VIII, IX)
        ]);

        // Menyimpan data kelas baru ke database
        Kelas::create($request->all());

        // Redirect ke halaman daftar kelas dengan pesan sukses
        return redirect()->route('admin.kelas.index')->with('success', 'Kelas berhasil ditambahkan');
    }

    /**
     * Menampilkan halaman detail kelas
     * Menampilkan informasi lengkap kelas termasuk siswa dan walikelas
     * 
     * @param Kelas $kelas - Objek kelas yang akan ditampilkan
     * @return \Illuminate\View\View - View detail kelas
     */
    public function show(Kelas $kelas)
    {
        // Menampilkan view show dan mengirim data kelas
        return view('admin.kelas.show', compact('kelas'));
    }

    /**
     * Menampilkan halaman form edit kelas
     * Mengambil data guru untuk dipilih sebagai walikelas
     * 
     * @param Kelas $kelas - Objek kelas yang akan diedit
     * @return \Illuminate\View\View - View form edit kelas
     */
    public function edit(Kelas $kelas)
    {
        // Mengambil semua data guru untuk dropdown walikelas
        $gurus = \App\Models\Guru::all();
        
        // Menampilkan view edit dan mengirim data kelas dan gurus
        return view('admin.kelas.edit', compact('kelas', 'gurus'));
    }

    /**
     * Mengupdate data kelas di database
     * 
     * @param Request $request - Data request dari form edit
     * @param Kelas $kelas - Objek kelas yang akan diupdate
     * @return \Illuminate\Http\RedirectResponse - Redirect ke halaman daftar dengan pesan sukses
     */
    public function update(Request $request, Kelas $kelas)
    {
        // Validasi input dari form edit
        $request->validate([
            'nama' => 'required',  // Nama kelas wajib diisi
            'tingkat' => 'required',  // Tingkat kelas wajib diisi
        ]);

        // Update data kelas dengan data baru dari request
        $kelas->update($request->all());

        // Redirect ke halaman daftar kelas dengan pesan sukses
        return redirect()->route('admin.kelas.index')->with('success', 'Kelas berhasil diperbarui');
    }

    /**
     * Menghapus data kelas dari database
     * 
     * @param Kelas $kelas - Objek kelas yang akan dihapus
     * @return \Illuminate\Http\RedirectResponse - Redirect ke halaman daftar dengan pesan sukses
     */
    public function destroy(Kelas $kelas)
    {
        // Menghapus data kelas dari database
        $kelas->delete();

        // Redirect ke halaman daftar kelas dengan pesan sukses
        return redirect()->route('admin.kelas.index')->with('success', 'Kelas berhasil dihapus');
    }
}
