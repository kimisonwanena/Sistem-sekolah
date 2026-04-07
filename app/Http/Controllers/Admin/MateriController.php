<?php
// Mendefinisikan namespace untuk controller ini (folder Admin)
namespace App\Http\Controllers\Admin;

// Mengimpor Controller dasar dari Laravel
use App\Http\Controllers\Controller;
// Mengimpor model Mapel untuk interaksi dengan tabel mata pelajaran
use App\Models\Mapel;
// Mengimpor model Materi untuk interaksi dengan tabel materi
use App\Models\Materi;
// Mengimpor Request untuk menangani input dari pengguna
use Illuminate\Http\Request;
// Mengimpor Facade Storage untuk operasi file
use Illuminate\Support\Facades\Storage;

/**
 * MateriController - Controller untuk mengelola data materi pembelajaran
 * Menambahkan, melihat, mengedit, dan menghapus materi pembelajaran
 * Materi dapat berupa file (PDF, DOC, XLS, PPT) yang diupload oleh guru
 */
class MateriController extends Controller
{
    /**
     * Menampilkan daftar semua materi pembelajaran
     * Dengan relasi ke mata pelajaran dan user yang mengupload
     * 
     * @return \Illuminate\View\View - View daftar materi
     */
    public function index()
    {
        // Mengambil semua data materi beserta relasi mapel dan user
        // Diurutkan dari yang terbaru
        $materis = Materi::with(['mapel', 'user'])->latest()->get();
        
        // Menampilkan view index dan mengirim data materis
        return view('admin.materi.index', compact('materis'));
    }

    /**
     * Menampilkan halaman form tambah materi
     * Mengambil data mata pelajaran untuk dipilih
     * 
     * @return \Illuminate\View\View - View form tambah materi
     */
    public function create()
    {
        // Mengambil semua data mata pelajaran untuk dropdown
        $mapels = Mapel::all();
        
        // Menampilkan view create dan mengirim data mapels
        return view('admin.materi.create', compact('mapels'));
    }

    /**
     * Menyimpan data materi baru ke database
     * File materi diupload dan disimpan di storage
     * 
     * @param Request $request - Data request dari form tambah materi
     * @return \Illuminate\Http\RedirectResponse - Redirect ke halaman daftar dengan pesan sukses
     */
    public function store(Request $request)
    {
        // Validasi input dari form
        $request->validate([
            'mapel_id' => 'required|exists:mapel,id',  // Mata pelajaran wajib dipilih
            'judul' => 'required',  // Judul materi wajib diisi
            'deskripsi' => 'nullable',  // Deskripsi opsional
            'file' => 'required|file|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx',  // File wajib, format yang diizinkan
        ]);

        // Mengambil file yang diupload
        $file = $request->file('file');
        // Membuat nama file unik dengan timestamp
        $fileName = time() . '_' . $file->getClientOriginalName();
        // Menyimpan file ke folder materi di storage public
        $filePath = $file->storeAs('materi', $fileName, 'public');

        // Menyimpan data materi ke database
        Materi::create([
            'mapel_id' => $request->mapel_id,  // ID mata pelajaran
            'user_id' => auth()->id(),  // ID user yang mengupload (guru/admin)
            'judul' => $request->judul,  // Judul materi
            'deskripsi' => $request->deskripsi,  // Deskripsi materi
            'file_path' => $filePath,  // Path file di storage
            'file_name' => $fileName,  // Nama file asli
        ]);

        // Redirect ke halaman daftar materi dengan pesan sukses
        return redirect()->route('admin.materi.index')->with('success', 'Materi berhasil ditambahkan');
    }

    /**
     * Menampilkan halaman detail materi
     * 
     * @param Materi $materi - Objek materi yang akan ditampilkan
     * @return \Illuminate\View\View - View detail materi
     */
    public function show(Materi $materi)
    {
        // Menampilkan view show dan mengirim data materi
        return view('admin.materi.show', compact('materi'));
    }

    /**
     * Menampilkan halaman form edit materi
     * Mengambil data mata pelajaran untuk dipilih
     * 
     * @param Materi $materi - Objek materi yang akan diedit
     * @return \Illuminate\View\View - View form edit materi
     */
    public function edit(Materi $materi)
    {
        // Mengambil semua data mata pelajaran untuk dropdown
        $mapels = Mapel::all();
        
        // Menampilkan view edit dan mengirim data materi dan mapels
        return view('admin.materi.edit', compact('materi', 'mapels'));
    }

    /**
     * Mengupdate data materi di database
     * Jika ada file baru, file lama akan dihapus dan diganti dengan file baru
     * 
     * @param Request $request - Data request dari form edit
     * @param Materi $materi - Objek materi yang akan diupdate
     * @return \Illuminate\Http\RedirectResponse - Redirect ke halaman daftar dengan pesan sukses
     */
    public function update(Request $request, Materi $materi)
    {
        // Validasi input dari form edit
        $request->validate([
            'mapel_id' => 'required|exists:mapel,id',  // Mata pelajaran wajib dipilih
            'judul' => 'required',  // Judul wajib diisi
            'deskripsi' => 'nullable',  // Deskripsi opsional
            'file' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx',  // File opsional
        ]);

        // Siapkan data untuk diupdate
        $data = [
            'mapel_id' => $request->mapel_id,  // ID mata pelajaran
            'judul' => $request->judul,  // Judul materi
            'deskripsi' => $request->deskripsi,  // Deskripsi materi
        ];

        // Jika ada file baru yang diupload
        if ($request->hasFile('file')) {
            // Hapus file lama dari storage jika ada
            if ($materi->file_path) {
                Storage::disk('public')->delete($materi->file_path);
            }

            // Ambil file baru
            $file = $request->file('file');
            // Buat nama file unik
            $fileName = time() . '_' . $file->getClientOriginalName();
            // Simpan file baru ke storage
            $filePath = $file->storeAs('materi', $fileName, 'public');

            // Update data file
            $data['file_path'] = $filePath;
            $data['file_name'] = $fileName;
        }

        // Update data materi di database
        $materi->update($data);

        // Redirect ke halaman daftar materi dengan pesan sukses
        return redirect()->route('admin.materi.index')->with('success', 'Materi berhasil diperbarui');
    }

    /**
     * Menghapus data materi dari database
     * File materi juga dihapus dari storage
     * 
     * @param Materi $materi - Objek materi yang akan dihapus
     * @return \Illuminate\Http\RedirectResponse - Redirect ke halaman daftar dengan pesan sukses
     */
    public function destroy(Materi $materi)
    {
        // Hapus file dari storage jika ada
        if ($materi->file_path) {
            Storage::disk('public')->delete($materi->file_path);
        }

        // Hapus data materi dari database
        $materi->delete();

        // Redirect ke halaman daftar materi dengan pesan sukses
        return redirect()->route('admin.materi.index')->with('success', 'Materi berhasil dihapus');
    }

    /**
     * Mendownload file materi
     * 
     * @param Materi $materi - Objek materi yang akan didownload
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse - Response file untuk didownload
     */
    public function download(Materi $materi)
    {
        // Mengembalikan response download file
        return response()->download(storage_path('app/public/' . $materi->file_path), $materi->file_name);
    }
}
