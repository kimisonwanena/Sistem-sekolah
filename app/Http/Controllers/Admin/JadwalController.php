<?php
// Mendefinisikan namespace untuk controller ini (folder Admin)
namespace App\Http\Controllers\Admin;

// Mengimpor Controller dasar dari Laravel
use App\Http\Controllers\Controller;
// Mengimpor model Jadwal untuk interaksi dengan tabel jadwal
use App\Models\Jadwal;
// Mengimpor Request untuk menangani input dari pengguna
use Illuminate\Http\Request;

/**
 * JadwalController - Controller untuk mengelola data jadwal pelajaran
 * Menambahkan, melihat, mengedit, dan menghapus jadwal pelajaran
 * Jadwal menghubungkan kelas, mata pelajaran, dan guru
 */
class JadwalController extends Controller
{
    /**
     * Menampilkan daftar semua jadwal pelajaran
     * Dengan relasi ke kelas, mata pelajaran, dan guru
     * 
     * @return \Illuminate\View\View - View daftar jadwal
     */
public function index()
    {
        $jadwals = Jadwal::with(['kelas', 'mapel', 'guru'])->latest()->paginate(20);
        return view('admin.jadwal.index', compact('jadwals'));
    }

    public function ipa()
    {
        $jadwals = Jadwal::with(['kelas', 'mapel', 'guru'])
            ->whereHas('kelas', function($q){ $q->where('kategori', 'IPA'); })
            ->latest()->paginate(20);
        $title = 'Jadwal IPA';
        return view('admin.jadwal.index', compact('jadwals', 'title'));
    }

    public function ips()
    {
        $jadwals = Jadwal::with(['kelas', 'mapel', 'guru'])
            ->whereHas('kelas', function($q){ $q->where('kategori', 'IPS'); })
            ->latest()->paginate(20);
        $title = 'Jadwal IPS';
        return view('admin.jadwal.index', compact('jadwals', 'title'));
    }

    /**
     * Menampilkan halaman form tambah jadwal
     * Mengambil data kelas, mapel, dan guru untuk dipilih
     * 
     * @return \Illuminate\View\View - View form tambah jadwal
     */
public function create()
    {
        // Kelas grouped by tingkat untuk dropdown optgroup
        $kelas = \App\Models\Kelas::orderBy('tingkat')->orderBy('kategori')->get()->groupBy('tingkat');
        
        // Mengambil semua data mata pelajaran untuk dropdown
        $mapels = \App\Models\Mapel::all();
        
        // Mengambil semua data guru untuk dropdown
        $gurus = \App\Models\Guru::all();
        
        // Menampilkan view create dan mengirim data kelas, mapels, gurus
        return view('admin.jadwal.create', compact('kelas', 'mapels', 'gurus'));
    }

    /**
     * Menyimpan data jadwal baru ke database
     * 
     * @param Request $request - Data request dari form tambah jadwal
     * @return \Illuminate\Http\RedirectResponse - Redirect ke halaman daftar dengan pesan sukses
     */
    public function store(Request $request)
    {
        // Validasi input dari form
        $request->validate([
            'kelas_id' => 'required',    // Kelas wajib dipilih
            'mapel_id' => 'required',    // Mata pelajaran wajib dipilih
            'guru_id' => 'required',     // Guru wajib dipilih
            'hari' => 'required',        // Hari wajib diisi (Senin-Sabtu)
            'jam_mulai' => 'required',   // Jam mulai wajib diisi
            'jam_selesai' => 'required', // Jam selesai wajib diisi
        ]);

        // Menyimpan data jadwal baru ke database
        Jadwal::create($request->all());

        // Redirect ke halaman daftar jadwal dengan pesan sukses
        return redirect()->route('admin.jadwal.index')->with('success', 'Jadwal berhasil ditambahkan');
    }

    /**
     * Menampilkan halaman detail jadwal
     * 
     * @param Jadwal $jadwal - Objek jadwal yang akan ditampilkan
     * @return \Illuminate\View\View - View detail jadwal
     */
    public function show(Jadwal $jadwal)
    {
        // Menampilkan view show dan mengirim data jadwal
        return view('admin.jadwal.show', compact('jadwal'));
    }

    /**
     * Menampilkan halaman form edit jadwal
     * Mengambil data kelas, mapel, dan guru untuk dipilih
     * 
     * @param Jadwal $jadwal - Objek jadwal yang akan diedit
     * @return \Illuminate\View\View - View form edit jadwal
     */
public function edit(Jadwal $jadwal)
    {
        // Kelas grouped by tingkat untuk dropdown optgroup
        $kelas = \App\Models\Kelas::orderBy('tingkat')->orderBy('kategori')->get()->groupBy('tingkat');
        
        // Mengambil semua data mata pelajaran untuk dropdown
        $mapels = \App\Models\Mapel::all();
        
        // Mengambil semua data guru untuk dropdown
        $gurus = \App\Models\Guru::all();
        
        // Menampilkan view edit dan mengirim data jadwal, kelas, mapels, gurus
        return view('admin.jadwal.edit', compact('jadwal', 'kelas', 'mapels', 'gurus'));
    }

    /**
     * Mengupdate data jadwal di database
     * 
     * @param Request $request - Data request dari form edit
     * @param Jadwal $jadwal - Objek jadwal yang akan diupdate
     * @return \Illuminate\Http\RedirectResponse - Redirect ke halaman daftar dengan pesan sukses
     */
    public function update(Request $request, Jadwal $jadwal)
    {
        // Validasi input dari form edit
        $request->validate([
            'kelas_id' => 'required',    // Kelas wajib dipilih
            'mapel_id' => 'required',    // Mata pelajaran wajib dipilih
            'guru_id' => 'required',     // Guru wajib dipilih
            'hari' => 'required',        // Hari wajib diisi
            'jam_mulai' => 'required',   // Jam mulai wajib diisi
            'jam_selesai' => 'required', // Jam selesai wajib diisi
        ]);

        // Update data jadwal dengan data baru dari request
        $jadwal->update($request->all());

        // Redirect ke halaman daftar jadwal dengan pesan sukses
        return redirect()->route('admin.jadwal.index')->with('success', 'Jadwal berhasil diperbarui');
    }

    /**
     * Menghapus data jadwal dari database
     * 
     * @param Jadwal $jadwal - Objek jadwal yang akan dihapus
     * @return \Illuminate\Http\RedirectResponse - Redirect ke halaman daftar dengan pesan sukses
     */
    public function destroy(Jadwal $jadwal)
    {
        // Menghapus data jadwal dari database
        $jadwal->delete();

        // Redirect ke halaman daftar jadwal dengan pesan sukses
        return redirect()->route('admin.jadwal.index')->with('success', 'Jadwal berhasil dihapus');
    }
}
