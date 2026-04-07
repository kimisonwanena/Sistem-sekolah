<?php
// Mendefinisikan namespace untuk controller ini (folder Admin)
namespace App\Http\Controllers\Admin;

// Mengimpor Controller dasar dari Laravel
use App\Http\Controllers\Controller;
// Mengimpor model User untuk interaksi dengan tabel users
use App\Models\User;
// Mengimpor Request untuk menangani input dari pengguna
use Illuminate\Http\Request;
// Mengimpor Facade Hash untuk mengenkripsi password
use Illuminate\Support\Facades\Hash;

/**
 * UserController - Controller untuk mengelola data user (akun pengguna)
 * Menambahkan, melihat, mengedit, menghapus, menyetujui, dan menolak user
 * User dapat berupa admin, guru, atau siswa
 */
class UserController extends Controller
{
    /**
     * Menampilkan daftar semua user
     * 
     * @return \Illuminate\View\View - View daftar user
     */
    public function index()
    {
        // Mengambil semua data user dari database
        $users = User::all();
        
        // Menampilkan view index dan mengirim data users
        return view('admin.users.index', compact('users'));
    }

    /**
     * Menampilkan halaman form tambah user
     * 
     * @return \Illuminate\View\View - View form tambah user
     */
    public function create()
    {
        // Menampilkan view create
        return view('admin.users.create');
    }

    /**
     * Menyimpan data user baru ke database
     * User yang dibuat admin langsung disetujui (is_approved = true)
     * 
     * @param Request $request - Data request dari form tambah user
     * @return \Illuminate\Http\RedirectResponse - Redirect ke halaman daftar dengan pesan sukses
     */
    public function store(Request $request)
    {
        // Validasi input dari form
        $request->validate([
            'name' => 'required',  // Nama wajib diisi
            'email' => 'required|email|unique:users',  // Email wajib, format email, unique di tabel users
            'password' => 'required|min:6',  // Password wajib, min 6 karakter
            'role' => 'required',  // Role wajib diisi (admin/guru/siswa)
        ]);

        // Membuat user baru di database
        $user = User::create([
            'name' => $request->name,  // Nama lengkap user
            'email' => $request->email,  // Email user
            'password' => Hash::make($request->password),  // Password dienkripsi
            'role' => $request->role,  // Role user
            'is_approved' => true,  // User yang dibuat admin langsung disetujui
            'approved_by' => auth()->id(),  // ID admin yang menyetujui
            'approved_at' => now(),  // Tanggal persetujuan
        ]);

        // Redirect ke halaman daftar user dengan pesan sukses
        return redirect()->route('admin.users.index')->with('success', 'User berhasil ditambahkan');
    }

    /**
     * Menyetujui user (guru/siswa) yang belum disetujui
     * Setelah disetujui, user dapat login ke sistem
     * 
     * @param User $user - Objek user yang akan disetujui
     * @return \Illuminate\Http\RedirectResponse - Redirect ke halaman daftar dengan pesan sukses
     */
    public function approve(User $user)
    {
        // Update status user menjadi disetujui
        $user->update([
            'is_approved' => true,  // Set status approve menjadi true
            'approved_by' => auth()->id(),  // ID admin yang menyetujui
            'approved_at' => now(),  // Tanggal persetujuan
        ]);

        // Redirect ke halaman daftar user dengan pesan sukses
        return redirect()->route('admin.users.index')->with('success', 'User berhasil disetujui! User sekarang dapat login.');
    }

    /**
     * Menolak dan menghapus user yang belum disetujui
     * User yang ditolak akan dihapus dari sistem
     * 
     * @param User $user - Objek user yang akan ditolak
     * @return \Illuminate\Http\RedirectResponse - Redirect ke halaman daftar dengan pesan sukses
     */
    public function reject(User $user)
    {
        // Simpan nama user sebelum dihapus untuk pesan
        $userName = $user->name;
        
        // Hapus user dari database
        $user->delete();

        // Redirect ke halaman daftar user dengan pesan sukses
        return redirect()->route('admin.users.index')->with('success', 'User ' . $userName . ' telah ditolak dan dihapus.');
    }

    /**
     * Menampilkan halaman detail user
     * 
     * @param User $user - Objek user yang akan ditampilkan
     * @return \Illuminate\View\View - View detail user
     */
    public function show(User $user)
    {
        // Menampilkan view show dan mengirim data user
        return view('admin.users.show', compact('user'));
    }

    /**
     * Menampilkan halaman form edit user
     * 
     * @param User $user - Objek user yang akan diedit
     * @return \Illuminate\View\View - View form edit user
     */
    public function edit(User $user)
    {
        // Menampilkan view edit dan mengirim data user
        return view('admin.users.edit', compact('user'));
    }

    /**
     * Mengupdate data user di database
     * Password hanya diupdate jika diisi
     * 
     * @param Request $request - Data request dari form edit
     * @param User $user - Objek user yang akan diupdate
     * @return \Illuminate\Http\RedirectResponse - Redirect ke halaman daftar dengan pesan sukses
     */
    public function update(Request $request, User $user)
    {
        // Validasi input dari form edit
        $request->validate([
            'name' => 'required',  // Nama wajib diisi
            'email' => 'required|email|unique:users,email,' . $user->id,  // Email wajib, kecuali untuk user ini
            'role' => 'required',  // Role wajib diisi
        ]);

        // Siapkan data untuk diupdate
        $data = [
            'name' => $request->name,  // Nama user
            'email' => $request->email,  // Email user
            'role' => $request->role,  // Role user
        ];

        // Jika password diisi, update password
        if ($request->password) {
            $data['password'] = Hash::make($request->password);  // Enkripsi password baru
        }

        // Update data user di database
        $user->update($data);

        // Redirect ke halaman daftar user dengan pesan sukses
        return redirect()->route('admin.users.index')->with('success', 'User berhasil diperbarui');
    }

    /**
     * Menghapus user dari database
     * 
     * @param User $user - Objek user yang akan dihapus
     * @return \Illuminate\Http\RedirectResponse - Redirect ke halaman daftar dengan pesan sukses
     */
    public function destroy(User $user)
    {
        // Menghapus user dari database
        $user->delete();

        // Redirect ke halaman daftar user dengan pesan sukses
        return redirect()->route('admin.users.index')->with('success', 'User berhasil dihapus');
    }
}
