<?php
// Mendefinisikan namespace untuk controller ini (folder Guru)
namespace App\Http\Controllers\Guru;

// Mengimpor Controller dasar dari Laravel
use App\Http\Controllers\Controller;
// Mengimpor model Guru untuk interaksi dengan tabel guru
use App\Models\Guru;
// Mengimpor model Mapel untuk interaksi dengan tabel mata pelajaran
use App\Models\Mapel;
// Mengimpor model Materi untuk interaksi dengan tabel materi
use App\Models\Materi;
// Mengimpor Request untuk menangani input dari pengguna
use Illuminate\Http\Request;
// Mengimpor Facade Storage untuk operasi file
use Illuminate\Support\Facades\Storage;

/**
 * MateriController - Controller untuk mengelola materi pembelajaran oleh guru
 * Guru dapat mengupload, mengedit, dan menghapus materi pelajaran
 * Materi berupa file (PDF, DOC, XLS, PPT) yang diupload guru
 */
class MateriController extends Controller
{
    /**
     * Helper function untuk mendapatkan atau membuat data guru
     * Jika user yang login belum memiliki data guru, buat otomatis
     * 
     * @return Guru - Objek guru
     */
    private function getOrCreateGuru()
    {
        // Mengambil data guru berdasarkan user yang login
        $guru = Guru::where('user_id', auth()->id())->first();
        
        // Jika data guru tidak ditemukan, buat data guru baru secara otomatis
        if (!$guru) {
            // Mengambil mata pelajaran pertama untuk diassign ke guru baru
            $firstMapel = Mapel::first();
            
            // Membuat data guru baru dengan data dari user yang login
            $guru = Guru::create([
                'user_id' => auth()->id(),  // ID user yang login
                'nama' => auth()->user()->name,  // Nama dari data user
                'nip' => 'BELUM DIATUR' . auth()->id(),  // NIP sementara
                'alamat' => '',  // Alamat kosong
                'no_telp' => '',  // No telepon kosong
                'tgl_lahir' => now(),  // Tanggal lahir dummy
                'jk' => 'L',  // Jenis kelamin default
                'mapel_id' => $firstMapel ? $firstMapel->id : null,  // Mapel yang diampu
            ]);
        }
        
        return $guru;
    }

    /**
     * Menampilkan daftar materi yang diupload oleh guru yang login
     * Hanya menampilkan materi untuk mata pelajaran yang diampu
     * 
     * @return \Illuminate\View\View - View daftar materi
     */
    public function index()
    {
        // Mendapatkan atau membuat data guru
        $guru = $this->getOrCreateGuru();

        // Mengambil ID mata pelajaran yang diajar oleh guru ini
        $mapelIds = [$guru->mapel_id];
        
        // Juga mengambil ID mata pelajaran dari jadwal mengajar
        $jadwalMapelIds = \App\Models\Jadwal::where('guru_id', $guru->id)->pluck('mapel_id')->unique()->toArray();
        $mapelIds = array_merge($mapelIds, $jadwalMapelIds);
        $mapelIds = array_unique($mapelIds);

        // Mengambil materi untuk mata pelajaran yang diajar
        // Dengan relasi ke mata pelajaran dan user
        $materis = Materi::with(['mapel', 'user'])
            ->whereIn('mapel_id', $mapelIds)  // Filter berdasarkan mapel yang diajar
            ->latest()  // Urutkan dari yang terbaru
            ->get();

        // Menampilkan view index dan mengirim data materis
        return view('guru.materi.index', compact('materis'));
    }

    /**
     * Menampilkan halaman form upload materi baru
     * Hanya menampilkan mata pelajaran yang diampu oleh guru
     * 
     * @return \Illuminate\View\View - View form upload materi
     */
    public function create()
    {
        // Mendapatkan atau membuat data guru
        $guru = $this->getOrCreateGuru();

        // Mengambil mata pelajaran yang diampu oleh guru ini
        $mapels = Mapel::where('id', $guru->mapel_id)->get();
        
        // Juga mengambil mata pelajaran dari jadwal mengajar
        $jadwalMapelIds = \App\Models\Jadwal::where('guru_id', $guru->id)->pluck('mapel_id')->unique();
        $jadwalMapels = Mapel::whereIn('id', $jadwalMapelIds)->get();
        
        // Menggabungkan dan menghapus duplikasi
        $mapels = $mapels->merge($jadwalMapels)->unique('id');

        // Menampilkan view create dan mengirim data mapels
        return view('guru.materi.create', compact('mapels'));
    }

    /**
     * Menyimpan materi baru ke database
     * Mengupload file materi ke storage
     * 
     * @param Request $request - Data request dari form upload
     * @return \Illuminate\Http\RedirectResponse - Redirect ke halaman daftar dengan pesan
     */
    public function store(Request $request)
    {
        // Mendapatkan atau membuat data guru
        $guru = $this->getOrCreateGuru();

        // Validasi input dari form
        $request->validate([
            'mapel_id' => 'required|exists:mapel,id',  // Mata pelajaran wajib ada
            'judul' => 'required',  // Judul materi wajib diisi
            'deskripsi' => 'nullable',  // Deskripsi opsional
            'file' => 'required|file|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx',  // File wajib, format yang diperbolehkan
        ]);

        // Verifikasi guru benar-benar mengajar mata pelajaran ini
        $mapelIds = [$guru->mapel_id];
        $jadwalMapelIds = \App\Models\Jadwal::where('guru_id', $guru->id)->pluck('mapel_id')->unique()->toArray();
        $mapelIds = array_merge($mapelIds, $jadwalMapelIds);
        
        // Jika guru tidak berhak, return dengan error
        if (!in_array($request->mapel_id, $mapelIds)) {
            return back()->with('error', 'Anda tidak berhak menambahkan materi untuk mapel ini');
        }

        // Mengambil file yang diupload
        $file = $request->file('file');
        // Membuat nama file unik dengan timestamp
        $fileName = time() . '_' . $file->getClientOriginalName();
        // Menyimpan file ke folder materi di storage
        $filePath = $file->storeAs('materi', $fileName, 'public');

        // Menyimpan data materi ke database
        Materi::create([
            'mapel_id' => $request->mapel_id,  // ID mata pelajaran
            'user_id' => auth()->id(),  // ID user yang upload
            'judul' => $request->judul,  // Judul materi
            'deskripsi' => $request->deskripsi,  // Deskripsi materi
            'file_path' => $filePath,  // Path file di storage
            'file_name' => $fileName,  // Nama file asli
        ]);

        // Redirect ke halaman daftar materi dengan pesan sukses
        return redirect()->route('guru.materi.index')->with('success', 'Materi berhasil ditambahkan');
    }

    /**
     * Menampilkan halaman form edit materi
     * 
     * @param Materi $materi - Objek materi yang akan diedit
     * @return \Illuminate\View\View - View form edit materi
     */
    public function edit(Materi $materi)
    {
        // Mendapatkan atau membuat data guru
        $guru = $this->getOrCreateGuru();

        // Mengambil semua mata pelajaran yang diajar oleh guru ini
        $mapelIds = [$guru->mapel_id];
        $jadwalMapelIds = \App\Models\Jadwal::where('guru_id', $guru->id)->pluck('mapel_id')->unique()->toArray();
        $mapelIds = array_merge($mapelIds, $jadwalMapelIds);
        $mapelIds = array_unique(array_filter($mapelIds));

        // Mengambil semua mapels untuk dropdown
        $mapels = Mapel::whereIn('id', $mapelIds)->get();
        
        // Jika tidak ada mapel yang diassign, tampilkan semua mapel
        if ($mapels->isEmpty()) {
            $mapels = Mapel::all();
        }

        // Menampilkan view edit dan mengirim data materi dan mapels
        return view('guru.materi.edit', compact('materi', 'mapels'));
    }

    /**
     * Mengupdate data materi di database
     * Dapat mengupload file baru untuk mengganti file lama
     * 
     * @param Request $request - Data request dari form edit
     * @param Materi $materi - Objek materi yang akan diupdate
     * @return \Illuminate\Http\RedirectResponse - Redirect ke halaman daftar dengan pesan
     */
    public function update(Request $request, Materi $materi)
    {
        // Mendapatkan atau membuat data guru
        $guru = $this->getOrCreateGuru();

        // Validasi input dari form edit
        $request->validate([
            'mapel_id' => 'required|exists:mapel,id',  // Mata pelajaran wajib ada
            'judul' => 'required',  // Judul wajib diisi
            'deskripsi' => 'nullable',  // Deskripsi opsional
            'file' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx',  // File opsional
        ]);

        // Mengambil semua mapel yang diajar
        $mapelIds = [$guru->mapel_id];
        $jadwalMapelIds = \App\Models\Jadwal::where('guru_id', $guru->id)->pluck('mapel_id')->unique()->toArray();
        $mapelIds = array_merge($mapelIds, $jadwalMapelIds);
        $mapelIds = array_unique(array_filter($mapelIds));
        
        // Jika tidak ada mapel yang diassign, izinkan semua mapel
        if (empty($mapelIds)) {
            $mapelIds = Mapel::pluck('id')->toArray();
        }
        
        // Verifikasi hak edit
        if (!in_array($request->mapel_id, $mapelIds)) {
            return back()->with('error', 'Anda tidak berhak mengedit materi untuk mapel ini');
        }

        // Siapkan data untuk diupdate
        $data = [
            'mapel_id' => $request->mapel_id,  // ID mata pelajaran
            'judul' => $request->judul,  // Judul materi
            'deskripsi' => $request->deskripsi,  // Deskripsi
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
            // Simpan file baru
            $filePath = $file->storeAs('materi', $fileName, 'public');

            // Update data file
            $data['file_path'] = $filePath;
            $data['file_name'] = $fileName;
        }

        // Update data materi di database
        $materi->update($data);

        // Redirect ke halaman daftar materi dengan pesan sukses
        return redirect()->route('guru.materi.index')->with('success', 'Materi berhasil diperbarui');
    }

    /**
     * Menghapus materi dari database
     * File materi juga dihapus dari storage
     * 
     * @param Materi $materi - Objek materi yang akan dihapus
     * @return \Illuminate\Http\RedirectResponse - Redirect ke halaman daftar dengan pesan
     */
    public function destroy(Materi $materi)
    {
        // Mendapatkan atau membuat data guru
        $guru = $this->getOrCreateGuru();

        // Mengambil semua mapel yang diajar
        $mapelIds = [$guru->mapel_id];
        $jadwalMapelIds = \App\Models\Jadwal::where('guru_id', $guru->id)->pluck('mapel_id')->unique()->toArray();
        $mapelIds = array_merge($mapelIds, $jadwalMapelIds);
        $mapelIds = array_unique(array_filter($mapelIds));
        
        // Jika tidak ada mapel yang diassign, verifikasi kepemilikan materi
        if (empty($mapelIds)) {
            if ($materi->user_id !== auth()->id()) {
                return back()->with('error', 'Anda tidak berhak menghapus materi ini');
            }
        } else {
            // Verifikasi guru berhak menghapus materi ini
            if (!in_array($materi->mapel_id, $mapelIds)) {
                return back()->with('error', 'Anda tidak berhak menghapus materi ini');
            }
        }

        // Hapus file dari storage jika ada
        if ($materi->file_path) {
            Storage::disk('public')->delete($materi->file_path);
        }

        // Hapus data materi dari database
        $materi->delete();

        // Redirect ke halaman daftar materi dengan pesan sukses
        return redirect()->route('guru.materi.index')->with('success', 'Materi berhasil dihapus');
    }

    /**
     * Mendownload file materi
     * 
     * @param Materi $materi - Objek materi yang akan didownload
     * @return \Symfony\Component\HttpFoundation\StreamedResponse|Response - File download
     */
    public function download(Materi $materi)
    {
        // Mengembalikan file untuk didownload
        return response()->download(storage_path('app/public/' . $materi->file_path), $materi->file_name);
    }
}
