<?php
// Mendefinisikan namespace untuk controller ini (folder Admin)
namespace App\Http\Controllers\Admin;

// Mengimpor Controller dasar dari Laravel
use App\Http\Controllers\Controller;
// Mengimpor model Guru untuk interaksi dengan tabel guru
use App\Models\Guru;
// Mengimpor model User untuk interaksi dengan tabel users
use App\Models\User;
// Mengimpor Request untuk menangani input dari pengguna
use Illuminate\Http\Request;
// Mengimpor Facade Hash untuk mengenkripsi password
use Illuminate\Support\Facades\Hash;
// Mengimpor Str helper untuk operasi string
use Illuminate\Support\Str;
// Mengimpor Log untuk debugging
use Illuminate\Support\Facades\Log;

/**
 * GuruController - Controller untuk mengelola data guru
 * Menambahkan, melihat, mengedit, dan menghapus data guru
 * Juga membuatkan akun user secara otomatis untuk setiap guru
 */
class GuruController extends Controller
{
    /**
     * Menampilkan daftar semua guru
     * Dengan relasi ke mata pelajaran yang diampu
     * 
     * @return \Illuminate\View\View - View daftar guru
     */
    public function index()
    {
        // Mengambil semua data guru beserta relasi mata pelajaran
        $gurus = Guru::with('mapel')->get();
        
        // Menampilkan view index dan mengirim data gurus
        return view('admin.guru.index', compact('gurus'));
    }

    /**
     * Menampilkan halaman form tambah guru
     * 
     * @return \Illuminate\View\View - View form tambah guru
     */
    public function create()
    {
        // Menampilkan view create
        return view('admin.guru.create');
    }

    /**
     * Menyimpan data guru baru ke database
     * Secara otomatis membuatkan akun user untuk guru
     * 
     * @param Request $request - Data request dari form tambah guru
     * @return \Illuminate\Http\RedirectResponse - Redirect ke halaman daftar dengan pesan sukses
     */
    public function store(Request $request)
    {
        // Validasi input dari form
        $validatedData = $request->validate([
            'nip' => 'required|unique:guru',  // NIP wajib, unique di tabel guru
            'nama' => 'required',  // Nama wajib diisi
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',  // Validasi foto (nullable)
        ], [
            'nip.required' => 'NIP wajib diisi',
            'nip.unique' => 'NIP sudah ada dalam database',
            'nama.required' => 'Nama wajib diisi',
        ]);

        try {
            // Handle upload foto
            $fotoPath = null;
            if ($request->hasFile('foto')) {
                $foto = $request->file('foto');
                $fotoName = time() . '_' . $foto->getClientOriginalName();
                // Use store to automatically create directory if not exists
                $path = $foto->store('guru', 'public');
                $fotoPath = $path;
            }

            // Membuat email unik dari nama guru
            // Format: nama@guru.smpnku.ac.id
            $baseEmail = Str::slug($request->nama) . '@guru.smpnku.ac.id';
            $email = $baseEmail;
            $counter = 1;
            
            // Cek apakah email sudah ada, jika ada tambahkan angka
            while (User::where('email', $email)->exists()) {
                $email = Str::slug($request->nama) . $counter . '@guru.smpnku.ac.id';
                $counter++;
            }

            // Membuat user baru secara otomatis untuk guru
            $user = User::create([
                'name' => $request->nama,  // Nama lengkap guru
                'email' => $email,  // Email yang sudah di-generate
                'password' => Hash::make('password123'),  // Password default: password123
                'role' => 'guru',  // Set role sebagai guru
            ]);

            // Membuat data guru baru yang terhubung dengan user
            $guru = Guru::create([
                'nip' => $request->nip,  // NIP guru
                'nama' => $request->nama,  // Nama lengkap guru
                'tempat_lahir' => $request->tempat_lahir,  // Tempat lahir guru
                'tgl_lahir' => $request->tgl_lahir,  // Tanggal lahir guru
                'jk' => $request->jk,  // Jenis kelamin guru
                'alamat' => $request->alamat,  // Alamat guru
                'no_telp' => $request->no_telp,  // Nomor telepon guru
                'status_pegawai' => $request->status_pegawai,  // Status Pegawai
                'pangkat_golang' => $request->pangkat_golang,  // Pangkat/Golong Ruang
                'no_sk_cpns' => $request->no_sk_cpns,  // No SK Cpns
                'no_sk_kontrak' => $request->no_sk_kontrak,  // No SK Kontrak
                'no_sk_honor' => $request->no_sk_honor,  // No SK Honor Pertama
                'no_sk_terait' => $request->no_sk_terait,  // No SK Teraikir
                'pendidikan_terakhir' => $request->pendidikan_terakhir,  // Pendidikan Terakhir
                'mapel_id' => $request->mapel_id,  // Mata pelajaran yang diampu
                'user_id' => $user->id,  // ID user yang terkait
                'foto' => $fotoPath,  // Foto guru
            ]);

            // Redirect ke halaman daftar guru dengan pesan sukses
            return redirect()->route('admin.guru.index')->with('success', 'Guru berhasil ditambahkan dengan akun user');
        } catch (\Exception $e) {
            // Log error untuk debugging
            Log::error('Error creating guru: ' . $e->getMessage());
            
            // Jika terjadi error, kembali ke form dengan pesan error
            return redirect()->back()
                ->with('error', 'Gagal menyimpan data guru: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Menampilkan halaman detail guru
     * 
     * @param Guru $guru - Objek guru yang akan ditampilkan
     * @return \Illuminate\View\View - View detail guru
     */
    public function show(Guru $guru)
    {
        // Menampilkan view show dan mengirim data guru
        return view('admin.guru.show', compact('guru'));
    }

    /**
     * Menampilkan halaman form edit guru
     * 
     * @param Guru $guru - Objek guru yang akan diedit
     * @return \Illuminate\View\View - View form edit guru
     */
    public function edit(Guru $guru)
    {
        // Menampilkan view edit dan mengirim data guru
        return view('admin.guru.edit', compact('guru'));
    }

    /**
     * Mengupdate data guru di database
     * 
     * @param Request $request - Data request dari form edit
     * @param Guru $guru - Objek guru yang akan diupdate
     * @return \Illuminate\Http\RedirectResponse - Redirect ke halaman daftar dengan pesan sukses
     */
    public function update(Request $request, Guru $guru)
    {
        // Validasi input dari form edit
        $request->validate([
            'nip' => 'required|unique:guru,nip,' . $guru->id,  // NIP wajib, kecuali untuk guru ini
            'nama' => 'required',  // Nama wajib diisi
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',  // Validasi foto (nullable)
        ]);

        try {
            // Siapkan data untuk diupdate
            $data = $request->except(['_token', '_method']);
            
            // Handle upload foto jika ada file baru
            if ($request->hasFile('foto')) {
                $foto = $request->file('foto');
                $fotoName = time() . '_' . $foto->getClientOriginalName();
                // Use store to automatically create directory if not exists
                $path = $foto->store('guru', 'public');
                $data['foto'] = $path;
            }

            // Update data guru dengan data baru
            $guru->update($data);

            // Redirect ke halaman daftar guru dengan pesan sukses
            return redirect()->route('admin.guru.index')->with('success', 'Guru berhasil diperbarui');
        } catch (\Exception $e) {
            // Log error untuk debugging
            Log::error('Error updating guru: ' . $e->getMessage());
            
            // Jika terjadi error, kembali ke form dengan pesan error
            return redirect()->back()
                ->with('error', 'Gagal memperbarui data guru: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Menghapus data guru dari database
     * Juga menghapus user terkait jika ada
     * 
     * @param Guru $guru - Objek guru yang akan dihapus
     * @return \Illuminate\Http\RedirectResponse - Redirect ke halaman daftar dengan pesan sukses
     */
    public function destroy(Guru $guru)
    {
        // Jika ada user terkait, hapus juga usernya
        if ($guru->user_id) {
            User::find($guru->user_id)?->delete();
        }
        
        // Hapus data guru dari database
        $guru->delete();

        // Redirect ke halaman daftar guru dengan pesan sukses
        return redirect()->route('admin.guru.index')->with('success', 'Guru berhasil dihapus');
    }
}
