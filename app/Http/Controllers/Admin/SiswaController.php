<?php
// Mendefinisikan namespace untuk controller ini (folder Admin)
namespace App\Http\Controllers\Admin;

// Mengimpor Controller dasar dari Laravel
use App\Http\Controllers\Controller;
// Mengimpor model Siswa untuk interaksi dengan tabel siswa
use App\Models\Siswa;
// Mengimpor model User untuk interaksi dengan tabel users
use App\Models\User;
// Mengimpor Request untuk menangani input dari pengguna
use Illuminate\Http\Request;
// Mengimpor Facade Hash untuk mengenkripsi password
use Illuminate\Support\Facades\Hash;
// Mengimpor Str helper untuk operasi string
use Illuminate\Support\Str;

/**
 * SiswaController - Controller untuk mengelola data siswa
 * Menambahkan, melihat, mengedit, dan menghapus data siswa
 * Juga membuatkan akun user secara otomatis untuk setiap siswa
 */
class SiswaController extends Controller
{
    /**
     * Menampilkan daftar semua siswa
     * Dengan relasi ke kelas masing-masing
     * Mendukung pencarian dan filter berdasarkan kelas
     * 
     * @return \Illuminate\View\View - View daftar siswa
     */
    public function index(Request $request)
    {
        // Query dasar dengan relasi kelas
        $query = Siswa::with(['kelas', 'user']);
        
        // Hitung jumlah siswa terhubung dan belum untuk statistik
        $siswa_terhubung = $query->clone()->whereNotNull('user_id')->count();
        $siswa_belum_terhubung = $query->clone()->whereNull('user_id')->count();
        
        // Filter berdasarkan pencarian nama atau NIS
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama', 'like', '%' . $search . '%')
                  ->orWhere('nis', 'like', '%' . $search . '%');
            });
        }
        
        // Filter berdasarkan kelas
        if ($request->has('kelas_id') && $request->kelas_id) {
            $query->where('kelas_id', $request->kelas_id);
        }
        
        // Filter berdasarkan status akun
        if ($request->has('status_akun') && $request->status_akun) {
            if ($request->status_akun == 'terhubung') {
                $query->whereNotNull('user_id');
            } elseif ($request->status_akun == 'belum') {
                $query->whereNull('user_id');
            }
        }
        
        // Ambil semua kelas untuk dropdown filter
        $kelas = \App\Models\Kelas::all();
        
        // Urutkan berdasarkan nama dan paginate
        $siswas = $query->orderBy('nama', 'asc')->paginate(15);
        
        // Kirim data ke view
        return view('admin.siswa.index', compact('siswas', 'kelas', 'siswa_terhubung', 'siswa_belum_terhubung'));
    }

    /**
     * Menampilkan halaman form tambah siswa
     * 
     * @return \Illuminate\View\View - View form tambah siswa
     */
    public function create()
    {
        // Menampilkan view create
        return view('admin.siswa.create');
    }

    /**
     * Menyimpan data siswa baru ke database
     * Catatan: Akun user dibuat sendiri oleh siswa melalui halaman register
     * 
     * @param Request $request - Data request dari form tambah siswa
     * @return \Illuminate\Http\RedirectResponse - Redirect ke halaman daftar dengan pesan sukses
     */
    public function store(Request $request)
    {
        // Validasi input dari form
        $request->validate([
            'nis' => 'required|unique:siswa',  // NIS wajib, unique di tabel siswa
            'nama' => 'required',  // Nama wajib diisi
        ]);

        // Membuat data siswa baru TANPA membuatkan akun user
        // Siswa harus register sendiri melalui halaman register
        Siswa::create([
            'nis' => $request->nis,  // NIS siswa
            'nik' => $request->nik,  // NIK - Nomor Induk Kependudukan
            'nama' => $request->nama,  // Nama lengkap siswa
            'jk' => $request->jk,  // Jenis kelamin siswa
            'tempat_lahir' => $request->tempat_lahir,  // Tempat lahir siswa
            'tgl_lahir' => $request->tgl_lahir,  // Tanggal lahir siswa
            'alamat' => $request->alamat,  // Alamat siswa
            'rt' => $request->rt,  // RT
            'rw' => $request->rw,  // RW
            'dusun' => $request->dusun,  // Dusun
            'kecamatan' => $request->kecamatan,  // Kecamatan
            'kode_pos' => $request->kode_pos,  // Kode Pos
            'jenis_tinggal' => $request->jenis_tinggal,  // Jenis Tinggal
            'jalan_transportasi' => $request->jalan_transportasi,  // Jalan Transportasi
            'no_telp' => $request->no_telp,  // Nomor telepon siswa
            'agama' => $request->agama,  // Agama siswa
            'shkun' => $request->shkun,  // SKHUN
            'penerima_kps' => $request->penerima_kps ?? 'Tidak',  // Penerima KPS
            'no_kps' => $request->no_kps,  // No KPS
            'kelas_id' => $request->kelas_id,  // ID kelas tempat siswa belajar
            'user_id' => null,  // dikosongkan - siswa akan membuat akun sendiri melalui register
            
            // Data Ayah
            'nama_ayah' => $request->nama_ayah,
            'nik_ayah' => $request->nik_ayah,
            'tahun_lahir_ayah' => $request->tahun_lahir_ayah,
            'jenjang_pendidikan_ayah' => $request->jenjang_pendidikan_ayah,
            'pekerjaan_ayah' => $request->pekerjaan_ayah,
            'pendapatan_ayah' => $request->pendapatan_ayah,
            
            // Data Ibu
            'nama_ibu' => $request->nama_ibu,
            'nik_ibu' => $request->nik_ibu,
            'tahun_lahir_ibu' => $request->tahun_lahir_ibu,
            'jenjang_pendidikan_ibu' => $request->jenjang_pendidikan_ibu,
            'pekerjaan_ibu' => $request->pekerjaan_ibu,
            'pendapatan_ibu' => $request->pendapatan_ibu,
        ]);

        // Redirect ke halaman daftar siswa dengan pesan sukses
        return redirect()->route('admin.siswa.index')->with('success', 'Siswa berhasil ditambahkan. Siswa dapat membuat akun sendiri melalui halaman register.');
    }

    /**
     * Menampilkan halaman detail siswa
     * 
     * @param Siswa $siswa - Objek siswa yang akan ditampilkan
     * @return \Illuminate\View\View - View detail siswa
     */
    public function show(Siswa $siswa)
    {
        // Menampilkan view show dan mengirim data siswa
        return view('admin.siswa.show', compact('siswa'));
    }

    /**
     * Menampilkan halaman form edit siswa
     * 
     * @param Siswa $siswa - Objek siswa yang akan diedit
     * @return \Illuminate\View\View - View form edit siswa
     */
    public function edit(Siswa $siswa)
    {
        // Mengambil semua user dengan role siswa yang belum terhubung ke siswa manapun
        $users = User::where('role', 'siswa')
            ->whereDoesntHave('siswa')
            ->get();
        
        // Jika siswa sudah punya user_id, tambahkan ke list
        if ($siswa->user_id) {
            $existingUser = User::find($siswa->user_id);
            if ($existingUser && !$users->contains($existingUser->id)) {
                $users->prepend($existingUser);
            }
        }
        
        // Menampilkan view edit dan mengirim data siswa dan users
        return view('admin.siswa.edit', compact('siswa', 'users'));
    }

    /**
     * Mengupdate data siswa di database
     * 
     * @param Request $request - Data request dari form edit
     * @param Siswa $siswa - Objek siswa yang akan diupdate
     * @return \Illuminate\Http\RedirectResponse - Redirect ke halaman daftar dengan pesan sukses
     */
    public function update(Request $request, Siswa $siswa)
    {
        // Validasi input dari form edit
        $request->validate([
            'nis' => 'required|unique:siswa,nis,' . $siswa->id,  // NIS wajib, kecuali untuk siswa ini
            'nama' => 'required',  // Nama wajib diisi
        ]);

        // Update data siswa dengan data baru dari request
        $siswa->update($request->all());

        // Redirect ke halaman daftar siswa dengan pesan sukses
        return redirect()->route('admin.siswa.index')->with('success', 'Siswa berhasil diperbarui');
    }

    /**
     * Menghapus data siswa dari database
     * Juga menghapus user terkait jika ada
     * 
     * @param Siswa $siswa - Objek siswa yang akan dihapus
     * @return \Illuminate\Http\RedirectResponse - Redirect ke halaman daftar dengan pesan sukses
     */
    public function destroy(Siswa $siswa)
    {
        // Jika ada user terkait, hapus juga usernya
        if ($siswa->user_id) {
            User::find($siswa->user_id)?->delete();
        }
        
        // Hapus data siswa dari database
        $siswa->delete();

        // Redirect ke halaman daftar siswa dengan pesan sukses
        return redirect()->route('admin.siswa.index')->with('success', 'Siswa berhasil dihapus');
    }
    
    /**
     * Menampilkan halaman bulk linkage + stats (ENHANCED)
     */
    public function hubungkanUser(Request $request)
    {
        // Stats
        $stats = [
            'total_siswa' => Siswa::count(),
            'terhubung' => Siswa::whereNotNull('user_id')->count(),
            'belum_terhubung' => Siswa::whereNull('user_id')->count(),
            'total_users_siswa' => User::where('role', 'siswa')->count(),
            'users_available' => User::where('role', 'siswa')->whereDoesntHave('siswa')->count()
        ];
        
        $unlinkedSiswa = Siswa::whereNull('user_id')->limit(50)->get();
        $availableUsers = User::where('role', 'siswa')->whereDoesntHave('siswa')->limit(50)->get();
        
        // Handle bulk action
        if ($request->bulk_action === 'auto_match') {
            $count = $this->autoMatchUsers();
            return back()->with('success', "✅ Auto-matched {$count} pairs!");
        }
        
        return view('admin.siswa.link', compact('stats', 'unlinkedSiswa', 'availableUsers'));
    }
    
    /**
     * Auto-match siswa to users (bulk)
     */
    private function autoMatchUsers()
    {
        $count = 0;
        $unlinkedSiswa = Siswa::whereNull('user_id')->get();
        
        foreach ($unlinkedSiswa as $siswa) {
            $user = User::where('role', 'siswa')
                ->whereDoesntHave('siswa')
                ->whereRaw("LOWER(name) LIKE ?", ['%' . strtolower($siswa->nama) . '%'])
                ->first();
                
            if ($user) {
                $siswa->update(['user_id' => $user->id]);
                $user->update(['name' => $siswa->nama]);
                $count++;
            }
        }
        
        \Log::info("Bulk auto-match: {$count} siswa linked");
        return $count;
    }
    
    /**
     * Single link (existing)
     */
    public function simpanHubungan(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id|unique:siswa,user_id',
            'siswa_id' => 'required|exists:siswa,id',
        ]);
        
        $siswa = Siswa::find($request->siswa_id);
        $user = User::find($request->user_id);
        
        $siswa->update(['user_id' => $user->id]);
        $user->update(['name' => $siswa->nama]);
        
        return redirect()->route('admin.siswa.index')->with('success', '✅ Linked: ' . $siswa->nama . ' ↔ ' . $user->name);
    }
}
