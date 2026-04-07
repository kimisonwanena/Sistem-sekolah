<?php
// Mendefinisikan namespace untuk controller ini (folder Admin)
namespace App\Http\Controllers\Admin;

// Mengimpor Controller dasar dari Laravel
use App\Http\Controllers\Controller;
// Mengimpor model Mapel untuk interaksi dengan tabel mata pelajaran
use App\Models\Mapel;
// Mengimpor Request untuk menangani input dari pengguna
use Illuminate\Http\Request;

/**
 * MapelController - Controller untuk mengelola data mata pelajaran
 * Menambahkan, melihat, mengedit, dan menghapus data mata pelajaran
 */
class MapelController extends Controller
{
    /**
     * Menampilkan daftar semua mata pelajaran
     * 
     * @return \Illuminate\View\View - View daftar mata pelajaran
     */
    public function index()
    {
        // Mengambil semua data mata pelajaran dari database
        $mapels = Mapel::all();
        
        // Menampilkan view index dan mengirim data mapels
        return view('admin.mapel.index', compact('mapels'));
    }

    /**
     * Menampilkan halaman form tambah mata pelajaran
     * 
     * @return \Illuminate\View\View - View form tambah mata pelajaran
     */
    public function create()
    {
        // Menampilkan view create
        return view('admin.mapel.create');
    }

    /**
     * Menyimpan data mata pelajaran baru ke database
     * 
     * @param Request $request - Data request dari form tambah mata pelajaran
     * @return \Illuminate\Http\RedirectResponse - Redirect ke halaman daftar dengan pesan sukses
     */
    public function store(Request $request)
    {
        // Validasi input dari form
        $request->validate([
            'kode' => 'required|unique:mapel',  // Kode mata pelajaran wajib, unique di tabel mapel
            'nama' => 'required',  // Nama mata pelajaran wajib diisi
        ]);

        // Menyimpan data mata pelajaran baru ke database
        Mapel::create($request->all());

        // Redirect ke halaman daftar mata pelajaran dengan pesan sukses
        return redirect()->route('admin.mapel.index')->with('success', 'Mata pelajaran berhasil ditambahkan');
    }

    /**
     * Menampilkan halaman detail mata pelajaran
     * 
     * @param Mapel $mapel - Objek mata pelajaran yang akan ditampilkan
     * @return \Illuminate\View\View - View detail mata pelajaran
     */
    public function show(Mapel $mapel)
    {
        // Menampilkan view show dan mengirim data mapel
        return view('admin.mapel.show', compact('mapel'));
    }

    /**
     * Menampilkan halaman form edit mata pelajaran
     * 
     * @param Mapel $mapel - Objek mata pelajaran yang akan diedit
     * @return \Illuminate\View\View - View form edit mata pelajaran
     */
    public function edit(Mapel $mapel)
    {
        // Menampilkan view edit dan mengirim data mapel
        return view('admin.mapel.edit', compact('mapel'));
    }

    /**
     * Mengupdate data mata pelajaran di database
     * 
     * @param Request $request - Data request dari form edit
     * @param Mapel $mapel - Objek mata pelajaran yang akan diupdate
     * @return \Illuminate\Http\RedirectResponse - Redirect ke halaman daftar dengan pesan sukses
     */
    public function update(Request $request, Mapel $mapel)
    {
        // Validasi input dari form edit
        $request->validate([
            'kode' => 'required|unique:mapel,kode,' . $mapel->id,  // Kode wajib, kecuali untuk mapel ini
            'nama' => 'required',  // Nama wajib diisi
        ]);

        // Update data mata pelajaran dengan data baru dari request
        $mapel->update($request->all());

        // Redirect ke halaman daftar mata pelajaran dengan pesan sukses
        return redirect()->route('admin.mapel.index')->with('success', 'Mata pelajaran berhasil diperbarui');
    }

    /**
     * Menghapus data mata pelajaran dari database
     * 
     * @param Mapel $mapel - Objek mata pelajaran yang akan dihapus
     * @return \Illuminate\Http\RedirectResponse - Redirect ke halaman daftar dengan pesan sukses
     */
    public function destroy(Mapel $mapel)
    {
        // Menghapus data mata pelajaran dari database
        $mapel->delete();

        // Redirect ke halaman daftar mata pelajaran dengan pesan sukses
        return redirect()->route('admin.mapel.index')->with('success', 'Mata pelajaran berhasil dihapus');
    }
}
