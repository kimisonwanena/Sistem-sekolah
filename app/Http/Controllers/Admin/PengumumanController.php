<?php
// Mendefinisikan namespace untuk controller ini (folder Admin)
namespace App\Http\Controllers\Admin;

// Mengimpor Controller dasar dari Laravel
use App\Http\Controllers\Controller;
// Mengimpor model Pengumuman untuk interaksi dengan tabel pengumuman
use App\Models\Pengumuman;
// Mengimpor Request untuk menangani input dari pengguna
use Illuminate\Http\Request;
// Mengimpor Str helper untuk operasi string
use Illuminate\Support\Str;

/**
 * PengumumanController - Controller untuk mengelola data pengumuman sekolah
 * Menambahkan, melihat, mengedit, dan menghapus pengumuman
 * Pengumuman dapat berupa draft atau sudah dipublikasikan
 */
class PengumumanController extends Controller
{
    /**
     * Menampilkan daftar semua pengumuman
     * Diurutkan dari yang terbaru
     * 
     * @return \Illuminate\View\View - View daftar pengumuman
     */
    public function index()
    {
        // Mengambil semua data pengumuman diurutkan dari yang terbaru
        $pengumumans = Pengumuman::latest()->get();
        
        // Menampilkan view index dan mengirim data pengumumans
        return view('admin.pengumuman.index', compact('pengumumans'));
    }

    /**
     * Menampilkan halaman form tambah pengumuman
     * 
     * @return \Illuminate\View\View - View form tambah pengumuman
     */
    public function create()
    {
        // Menampilkan view create
        return view('admin.pengumuman.create');
    }

    /**
     * Menyimpan data pengumuman baru ke database
     * 
     * @param Request $request - Data request dari form tambah pengumuman
     * @return \Illuminate\Http\RedirectResponse - Redirect ke halaman daftar dengan pesan sukses
     */
    public function store(Request $request)
    {
        // Validasi input dari form
        $request->validate([
            'judul' => 'required',
            'isi' => 'required',
            'kategori' => 'required|in:berita,pengumuman,sekolah,pendidikan,acara',
            'hari' => 'nullable',
            'jam' => 'nullable',
            'tgl_post' => 'required',
            'status' => 'required|in:published,draft',
            'file_path' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        // Inisialisasi variabel untuk file path
        $filePath = null;

        // Jika ada file yang diupload
        if ($request->hasFile('file_path')) {
            // Ambil file
            $file = $request->file('file_path');
            // Bersihkan nama file - hapus spasi dan karakter khusus
            $extension = $file->getClientOriginalExtension();
            // Buat nama file yang bersih dengan waktu dan random string
            $filename = time() . '_' . Str::random(10) . '.' . $extension;
            
            // Simpan file ke storage/app/public/pengumuman (menggunakan disk 'public')
            $file->storeAs('pengumuman', $filename, 'public');
            $filePath = 'pengumuman/' . $filename;
        }

        // Ambil nama user yang sedang login sebagai author
        $authorName = auth()->user()->name ?? 'Admin';

        // Menyimpan data pengumuman ke database
        Pengumuman::create([
            'judul' => $request->judul,
            'isi' => $request->isi,
            'kategori' => $request->kategori,
            'hari' => $request->hari,
            'jam' => $request->jam,
            'tgl_post' => $request->tgl_post,
            'status' => $request->status,
            'user_id' => auth()->id(),
            'author' => $authorName,
            'file_path' => $filePath,
        ]);

        // Redirect ke halaman daftar pengumuman dengan pesan sukses
        return redirect()->route('admin.pengumuman.index')->with('success', 'Pengumuman berhasil ditambahkan');
    }

    /**
     * Menampilkan halaman detail pengumuman
     * 
     * @param Pengumuman $pengumuman - Objek pengumuman yang akan ditampilkan
     * @return \Illuminate\View\View - View detail pengumuman
     */
    public function show(Pengumuman $pengumuman)
    {
        // Menampilkan view show dan mengirim data pengumuman
        return view('admin.pengumuman.show', compact('pengumuman'));
    }

    /**
     * Menampilkan halaman form edit pengumuman
     * 
     * @param Pengumuman $pengumuman - Objek pengumuman yang akan diedit
     * @return \Illuminate\View\View - View form edit pengumuman
     */
    public function edit(Pengumuman $pengumuman)
    {
        // Menampilkan view edit dan mengirim data pengumuman
        return view('admin.pengumuman.edit', compact('pengumuman'));
    }

    /**
     * Mengupdate data pengumuman di database
     * 
     * @param Request $request - Data request dari form edit
     * @param Pengumuman $pengumuman - Objek pengumuman yang akan diupdate
     * @return \Illuminate\Http\RedirectResponse - Redirect ke halaman daftar dengan pesan sukses
     */
    public function update(Request $request, Pengumuman $pengumuman)
    {
        // Validasi input dari form edit
        $request->validate([
            'judul' => 'required',
            'isi' => 'required',
            'kategori' => 'required|in:berita,pengumuman,sekolah,pendidikan,acara',
            'hari' => 'nullable',
            'jam' => 'nullable',
            'tgl_post' => 'required',
            'status' => 'required|in:published,draft',
            'file_path' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        // Siapkan data untuk diupdate
        $data = [
            'judul' => $request->judul,
            'isi' => $request->isi,
            'kategori' => $request->kategori,
            'hari' => $request->hari,
            'jam' => $request->jam,
            'tgl_post' => $request->tgl_post,
            'status' => $request->status,
        ];

        // Jika ada file baru yang diupload
        if ($request->hasFile('file_path')) {
            // Hapus file lama jika ada
            if ($pengumuman->file_path) {
                \Storage::disk('public')->delete($pengumuman->file_path);
            }
            
            // Ambil file
            $file = $request->file('file_path');
            // Bersihkan nama file
            $extension = $file->getClientOriginalExtension();
            $filename = time() . '_' . Str::random(10) . '.' . $extension;
            
            // Simpan file baru ke disk public
            $file->storeAs('pengumuman', $filename, 'public');
            $data['file_path'] = 'pengumuman/' . $filename;
        }

        // Update data pengumuman di database
        $pengumuman->update($data);

        // Redirect ke halaman daftar pengumuman dengan pesan sukses
        return redirect()->route('admin.pengumuman.index')->with('success', 'Pengumuman berhasil diperbarui');
    }

    /**
     * Menghapus data pengumuman dari database
     * 
     * @param Pengumuman $pengumuman - Objek pengumuman yang akan dihapus
     * @return \Illuminate\Http\RedirectResponse - Redirect ke halaman daftar dengan pesan sukses
     */
    public function destroy(Pengumuman $pengumuman)
    {
        // Hapus file jika ada
        if ($pengumuman->file_path) {
            \Storage::disk('public')->delete($pengumuman->file_path);
        }
        
        // Menghapus data pengumuman dari database
        $pengumuman->delete();

        // Redirect ke halaman daftar pengumuman dengan pesan sukses
        return redirect()->route('admin.pengumuman.index')->with('success', 'Pengumuman berhasil dihapus');
    }
}
