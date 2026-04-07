<?php
// Mendefinisikan namespace untuk controller ini (folder Admin)
namespace App\Http\Controllers\Admin;

// Mengimpor Controller dasar dari Laravel
use App\Http\Controllers\Controller;
// Mengimpor model Galeri untuk interaksi dengan tabel galeri
use App\Models\Galeri;
// Mengimpor Request untuk menangani input dari pengguna
use Illuminate\Http\Request;
// Mengimpor Facade Storage untuk operasi file
use Illuminate\Support\Facades\Storage;

/**
 * GaleriController - Controller untuk mengelola data galeri sekolah
 * Menambahkan, melihat, mengedit, dan menghapus foto/video galeri
 * Galeri dapat berupa foto (upload) atau video (URL YouTube)
 */
class GaleriController extends Controller
{
    /**
     * Menampilkan daftar semua galeri
     * Diurutkan dari yang terbaru
     * 
     * @return \Illuminate\View\View - View daftar galeri
     */
    public function index()
    {
        // Mengambil semua data galeri diurutkan dari yang terbaru
        $galeris = Galeri::latest()->get();
        
        // Menampilkan view index dan mengirim data galeris
        return view('admin.galeri.index', compact('galeris'));
    }

    /**
     * Menampilkan halaman form tambah galeri
     * 
     * @return \Illuminate\View\View - View form tambah galeri
     */
    public function create()
    {
        // Menampilkan view create
        return view('admin.galeri.create');
    }

    /**
     * Menyimpan data galeri baru ke database
     * Dapat berupa foto (upload) atau video (URL)
     * 
     * @param Request $request - Data request dari form tambah galeri
     * @return \Illuminate\Http\RedirectResponse - Redirect ke halaman daftar dengan pesan sukses
     */
    public function store(Request $request)
    {
        // Validasi input dari form
        $request->validate([
            'judul' => 'required',  // Judul galeri wajib diisi
            'tipe' => 'required|in:foto,video',  // Tipe wajib: foto atau video
            'file' => 'required_if:tipe,foto|file|mimes:jpeg,png,jpg,gif,webp|max:5120',  // File foto wajib jika tipe foto
            'video_url' => 'required_if:tipe,video|url',  // URL video wajib jika tipe video
            'deskripsi' => 'nullable',  // Deskripsi opsional
        ]);

        // Siapkan data untuk disimpan
        $data = [
            'judul' => $request->judul,  // Judul galeri
            'deskripsi' => $request->deskripsi,  // Deskripsi galeri
            'tipe' => $request->tipe,  // Tipe galeri (foto/video)
            'user_id' => auth()->id(),  // ID user yang mengupload
        ];

        // Jika tipe adalah foto, upload file
        if ($request->tipe === 'foto') {
            if ($request->hasFile('file')) {
                // Ambil file yang diupload
                $file = $request->file('file');
                // Buat nama file unik
                $filename = time() . '_' . $file->getClientOriginalName();
                // Simpan file ke folder galeri di storage
                $path = $file->storeAs('galeri', $filename, 'public');
                $data['file_path'] = $path;  // Simpan path file
            }
        } 
        // Jika tipe adalah video, simpan URL video
        elseif ($request->tipe === 'video') {
            $data['video_url'] = $request->video_url;  // Simpan URL video
            $data['file_path'] = null;  // Video tidak perlu file path
        }

        // Simpan data galeri ke database
        Galeri::create($data);

        // Redirect ke halaman daftar galeri dengan pesan sukses
        return redirect()->route('admin.galeri.index')->with('success', 'Galeri berhasil ditambahkan');
    }

    /**
     * Menampilkan halaman detail galeri
     * 
     * @param Galeri $galeri - Objek galeri yang akan ditampilkan
     * @return \Illuminate\View\View - View detail galeri
     */
    public function show(Galeri $galeri)
    {
        // Menampilkan view show dan mengirim data galeri
        return view('admin.galeri.show', compact('galeri'));
    }

    /**
     * Menampilkan halaman form edit galeri
     * 
     * @param Galeri $galeri - Objek galeri yang akan diedit
     * @return \Illuminate\View\View - View form edit galeri
     */
    public function edit(Galeri $galeri)
    {
        // Menampilkan view edit dan mengirim data galeri
        return view('admin.galeri.edit', compact('galeri'));
    }

    /**
     * Mengupdate data galeri di database
     * Jika ada file baru, file lama akan dihapus dan diganti
     * 
     * @param Request $request - Data request dari form edit
     * @param Galeri $galeri - Objek galeri yang akan diupdate
     * @return \Illuminate\Http\RedirectResponse - Redirect ke halaman daftar dengan pesan sukses
     */
    public function update(Request $request, Galeri $galeri)
    {
        // Validasi input dari form edit
        $request->validate([
            'judul' => 'required',  // Judul wajib diisi
            'tipe' => 'required|in:foto,video',  // Tipe wajib
            'file' => 'file|mimes:jpeg,png,jpg,gif,webp|max:5120',  // File opsional
            'video_url' => 'url',  // URL video harus valid
            'deskripsi' => 'nullable',  // Deskripsi opsional
        ]);

        // Siapkan data untuk diupdate
        $data = [
            'judul' => $request->judul,  // Judul galeri
            'deskripsi' => $request->deskripsi,  // Deskripsi galeri
            'tipe' => $request->tipe,  // Tipe galeri
        ];

        // Jika tipe adalah foto
        if ($request->tipe === 'foto') {
            // Jika ada file baru yang diupload
            if ($request->hasFile('file')) {
                // Hapus file lama dari storage jika ada
                if ($galeri->file_path && Storage::disk('public')->exists($galeri->file_path)) {
                    Storage::disk('public')->delete($galeri->file_path);
                }
                
                // Ambil file baru
                $file = $request->file('file');
                // Buat nama file unik
                $filename = time() . '_' . $file->getClientOriginalName();
                // Simpan file baru ke storage
                $path = $file->storeAs('galeri', $filename, 'public');
                $data['file_path'] = $path;  // Update path file
            }
            $data['video_url'] = null;  // Reset video URL
        } 
        // Jika tipe adalah video
        elseif ($request->tipe === 'video') {
            $data['video_url'] = $request->video_url;  // Update URL video
            $data['file_path'] = $galeri->file_path;  // Pertahankan file path foto jika ada
        }

        // Update data galeri di database
        $galeri->update($data);

        // Redirect ke halaman daftar galeri dengan pesan sukses
        return redirect()->route('admin.galeri.index')->with('success', 'Galeri berhasil diperbarui');
    }

    /**
     * Menghapus data galeri dari database
     * File foto juga dihapus dari storage
     * 
     * @param Galeri $galeri - Objek galeri yang akan dihapus
     * @return \Illuminate\Http\RedirectResponse - Redirect ke halaman daftar dengan pesan sukses
     */
    public function destroy(Galeri $galeri)
    {
        // Hapus file dari storage jika ada
        if ($galeri->file_path && Storage::disk('public')->exists($galeri->file_path)) {
            Storage::disk('public')->delete($galeri->file_path);
        }
        
        // Hapus data galeri dari database
        $galeri->delete();

        // Redirect ke halaman daftar galeri dengan pesan sukses
        return redirect()->route('admin.galeri.index')->with('success', 'Galeri berhasil dihapus');
    }
}
