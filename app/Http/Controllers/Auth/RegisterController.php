<?php
// Mendefinisikan namespace untuk controller ini (folder Auth)
namespace App\Http\Controllers\Auth;

// Mengimpor Controller dasar dari Laravel
use App\Http\Controllers\Controller;
// Mengimpor model User untuk interaksi dengan tabel users
use App\Models\User;
// Mengimpor model Siswa untuk interaksi dengan tabel siswa
use App\Models\Siswa;
// Mengimpor model Guru untuk interaksi dengan tabel guru
use App\Models\Guru;
// Mengimpor trait RegistersUsers dari Laravel untuk fungsionalitas registrasi
use Illuminate\Foundation\Auth\RegistersUsers;
// Mengimpor Facade Hash untuk mengenkripsi password
use Illuminate\Support\Facades\Hash;
// Mengimpor Validator untuk validasi input
use Illuminate\Support\Facades\Validator;

/**
 * RegisterController - Controller untuk menangani registrasi user baru
 * Memproses pendaftaran user dengan role guru atau siswa
 * User baru memerlukan persetujuan admin sebelum bisa login
 */
class RegisterController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    | Controller ini menangani registrasi user baru ke sistem
    | User akan dibuat dengan status belum disetujui (is_approved = false)
    | Admin harus menyetujui user agar bisa login
    */

    /**
     * Menampilkan halaman form registrasi
     * Tampilan untuk user baru mendaftar
     * 
     * @return \Illuminate\View\View - View form registrasi
     */
    public function showRegistrationForm()
    {
        // Menampilkan view form registrasi
        return view('auth.register');
    }

    /**
     * Memproses registrasi user baru
     * Membuat user baru dan data terkait (siswa/guru)
     * 
     * @param \Illuminate\Http\Request $request - Data request dari form registrasi
     * @return \Illuminate\Http\RedirectResponse - Redirect ke halaman login dengan pesan
     */
    public function register(\Illuminate\Http\Request $request)
    {
        // Validasi data input menggunakan method validator
        $this->validator($request->all())->validate();

        // Membuat user baru menggunakan method create
        $user = $this->create($request->all());

        // Jika role adalah siswa, buat data siswa
        if ($user->role === 'siswa') {
            $this->createSiswa($user, $request->all());
        } 
        // Jika role adalah guru, buat data guru
        elseif ($user->role === 'guru') {
            $this->createGuru($user, $request->all());
        }

        // Redirect ke halaman login dengan pesan menunggu persetujuan admin
        return redirect()->route('login')->with('success', 'Akun berhasil didaftar! Silakan tunggu persetujuan dari admin untuk dapat login.');
    }

    /**
     * Validasi data input registrasi
     * 
     * @param array $data - Data yang akan divalidasi
     * @return \Illuminate\Contracts\Validation\Validator - Objek validator
     */
    protected function validator(array $data)
    {
        // Mengembalikan validator dengan rules
        return Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],       // Nama wajib, string, maks 255 karakter
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],  // Email wajib, format email, unique
            'password' => ['required', 'string', 'min:8', 'confirmed'],  // Password min 8 karakter, harus konfirmasi
            'role' => ['required', 'in:guru,siswa'],  // Role wajib dipilih (guru atau siswa), admin tidak bisa daftar sendiri
        ]);
    }

    /**
     * Membuat user baru di database
     * 
     * @param array $data - Data user yang akan dibuat
     * @return User - Objek user yang baru dibuat
     */
    protected function create(array $data)
    {
        // Membuat user baru dengan role yang dipilih
        return User::create([
            'name' => $data['name'],  // Nama lengkap user
            'email' => $data['email'],  // Email user
            'password' => Hash::make($data['password']),  // Password dienkripsi
            'role' => $data['role'],  // Role user (guru/siswa)
            'is_approved' => false,  // Default belum disetujui oleh admin
        ]);
    }

    /**
     * Membuat data siswa terkait dengan user
     * Dipanggil jika role yang dipilih adalah siswa
     * 
     * @param User $user - Objek user yang baru dibuat
     * @param array $data - Data tambahan dari form
     * @return Siswa - Objek siswa yang baru dibuat
     */
    protected function createSiswa(User $user, array $data)
    {
        // Mencari kelas pertama untuk sementara (nanti admin bisa ubah)
        $kelas = \App\Models\Kelas::first();
        
        // Membuat data siswa baru yang terhubung dengan user
        return Siswa::create([
            'nis' => 'SISWA' . time(),  // Generate NIS unik dengan prefix SISWA + timestamp
            'nama' => $data['name'],  // Nama siswa
            'alamat' => $data['alamat'] ?? '-',  // Alamat siswa
            'no_telp' => $data['no_telp'] ?? '-',  // Nomor telepon siswa
            'tgl_lahir' => $data['tgl_lahir'] ?? now(),  // Tanggal lahir
            'jk' => $data['jk'] ?? 'L',  // Jenis kelamin default L
            'user_id' => $user->id,  // ID user yang terkait
            'kelas_id' => $kelas->id ?? null,  // ID kelas pertama
        ]);
    }

    /**
     * Membuat data guru terkait dengan user
     * Dipanggil jika role yang dipilih adalah guru
     * 
     * @param User $user - Objek user yang baru dibuat
     * @param array $data - Data tambahan dari form
     * @return Guru - Objek guru yang baru dibuat
     */
    protected function createGuru(User $user, array $data)
    {
        // Membuat data guru baru yang terhubung dengan user
        return Guru::create([
            'nip' => 'GURU' . time(),  // Generate NIP unik dengan prefix GURU + timestamp
            'nama' => $data['name'],  // Nama guru
            'alamat' => $data['alamat'] ?? '-',  // Alamat guru
            'no_telp' => $data['no_telp'] ?? '-',  // Nomor telepon guru
            'tgl_lahir' => $data['tgl_lahir'] ?? now(),  // Tanggal lahir
            'jk' => $data['jk'] ?? 'L',  // Jenis kelamin default L
            'user_id' => $user->id,  // ID user yang terkait
        ]);
    }
}
