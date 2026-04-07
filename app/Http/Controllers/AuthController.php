<?php
// Menghubungkan dengan namespace App\Http\Controllers untuk mengorganisir kode
namespace App\Http\Controllers;

// Mengimpor model User untuk interaksi dengan database
use App\Models\User;
// Mengimpor model Siswa untuk interaksi dengan database
use App\Models\Siswa;
// Mengimpor Request untuk menangani input dari pengguna
use Illuminate\Http\Request;
// Mengimpor Facade Auth untuk autentikasi pengguna
use Illuminate\Support\Facades\Auth;
// Mengimpor Facade Hash untuk enkripsi password
use Illuminate\Support\Facades\Hash;
// Mengimpor exception ValidationException untuk validasi
use Illuminate\Validation\ValidationException;

/**
 * AuthController - Controller untuk menangani autentikasi pengguna
 * Berfungsi untuk login, registrasi, dan logout pengguna
 */
class AuthController extends Controller
{
    /**
     * Menampilkan halaman form login
     * Jika pengguna sudah login, akan diarahkan ke dashboard sesuai role
     * 
     * @return \Illuminate\View\View - View halaman login atau redirect ke dashboard
     */
    public function showLoginForm()
    {
        // Cek apakah pengguna sudah login menggunakan Auth
        if (Auth::check()) {
            // Ambil data user yang sedang login
            $user = Auth::user();
            
            // Jika role adalah admin, arahkan ke dashboard admin
            if ($user->role === 'admin') {
                return redirect()->route('admin.dashboard');
            } 
            // Jika role adalah guru, arahkan ke dashboard guru
            elseif ($user->role === 'guru') {
                return redirect()->route('guru.dashboard');
            } 
            // Jika role adalah siswa, arahkan ke dashboard siswa
            elseif ($user->role === 'siswa') {
                return redirect()->route('siswa.dashboard');
            }
        }
        
        // Tampilkan view form login jika belum login
        return view('auth.login');
    }

    /**
     * Memproses data login pengguna
     * Validasi input dan cek kredensial pengguna
     * 
     * @param Request $request - Data request yang berisi email dan password
     * @return \Illuminate\Http\RedirectResponse - Redirect ke dashboard atau kembali dengan error
     */
    public function login(Request $request)
    {
        // CEK: Jika ada user yang sudah login, logout terlebih dahulu
        // Ini mengatasi masalah ketika user belum logout lalu login dengan akun berbeda
        if (Auth::check()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        // Validasi input email dan password wajib diisi
        $request->validate([
            'email' => 'required|email',  // Email wajib diisi dan format email valid
            'password' => 'required',     // Password wajib diisi
        ]);

        // Ambil user dari database berdasarkan email yang diinput
        $user = User::where('email', $request->email)->first();

        // Cek apakah user ada di database
        if (!$user) {
            // Jika tidak ada, tampilkan pesan error
            return back()->withErrors([
                'email' => 'Email tidak terdaftar dalam sistem.',
            ])->withInput();
        }

        // Cek password menggunakan Hash::check untuk mencocokkan dengan password di database
        if (!Hash::check($request->password, $user->password)) {
            // Jika password tidak cocok, tampilkan pesan error
            return back()->withErrors([
                'email' => 'Password yang Anda masukkan salah.',
            ])->withInput();
        }

        // Cek approval untuk non-admin (guru dan siswa harus disetujui admin dulu)
        if ($user->role !== 'admin' && $user->is_approved != 1) {
            // Jika belum disetujui, tampilkan pesan error
            return back()->withErrors([
                'email' => 'Akun Anda belum disetujui oleh admin. Silakan hubungi admin.',
            ])->withInput();
        }

        // Login user menggunakan Auth facade
        Auth::login($user);
        // Regenerate session untuk keamanan
        $request->session()->regenerate();

        // Redirect berdasarkan role user
        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        } elseif ($user->role === 'guru') {
            return redirect()->route('guru.dashboard');
        } elseif ($user->role === 'siswa') {
            return redirect()->route('siswa.dashboard');
        }

        // Default redirect ke halaman utama
        return redirect('/');
    }

    /**
     * Menampilkan halaman form registrasi
     * 
     * @return \Illuminate\View\View - View halaman registrasi
     */
    public function showRegisterForm()
    {
        return view('auth.register');
    }

    /**
     * Memproses data registrasi pengguna baru
     * Membuat user baru dengan role yang dipilih
     * Untuk siswa: verifikasi NIS dan hubungkan dengan data siswa
     * 
     * @param Request $request - Data request yang berisi informasi registrasi
     * @return \Illuminate\Http\RedirectResponse - Redirect ke halaman utama setelah registrasi
     */
    public function register(Request $request)
    {
        // Validasi input registrasi dasar
        $request->validate([
            'name' => 'required|string|max:255',           // Nama wajib diisi, string, maks 255 karakter
            'email' => 'required|string|email|max:255|unique:users',  // Email wajib, unique di tabel users
            'password' => 'required|string|min:8|confirmed', // Password min 8 karakter dan konfirmasi wajib
            'role' => 'required|in:admin,guru,siswa',      // Role wajib dipilih dari opsi yang ada
        ]);

        // Jika role adalah siswa, wajib isi NIS untuk verifikasi
        if ($request->role === 'siswa') {
            $request->validate([
                'nis' => 'required',  // NIS wajib diisi untuk siswa
            ]);

            // Cari siswa dengan NIS yang diinput
            $siswa = Siswa::where('nis', $request->nis)->first();

            // Cek apakah NIS ada di database
            if (!$siswa) {
                return back()->withErrors([
                    'nis' => 'NIS yang Anda masukkan tidak terdaftar. Silakan hubungi admin.',
                ])->withInput();
            }

            // Cek apakah siswa sudah punya akun
            if ($siswa->user_id) {
                return back()->withErrors([
                    'nis' => 'NIS ini sudah terdaftar. Silakan login atau hubungi admin.',
                ])->withInput();
            }

            // Validasi nama sesuai dengan data siswa
            if (strtolower($siswa->nama) !== strtolower($request->name)) {
                return back()->withErrors([
                    'name' => 'Nama tidak cocok dengan data siswa. Gunakan nama lengkap sesuai NIS.',
                ])->withInput();
            }
        }

        // Buat user baru di database
        $user = User::create([
            'name' => $request->name,                               // Nama lengkap user
            'email' => $request->email,                            // Email user
            'password' => Hash::make($request->password),          // Password dienkripsi dengan Hash
            'role' => $request->role,                              // Role user (admin/guru/siswa)
            'is_approved' => $request->role === 'admin' ? true : false, // Hanya admin yang langsung disetujui
        ]);

        // Jika role adalah siswa, hubungkan user dengan data siswa
        if ($request->role === 'siswa' && isset($siswa)) {
            $siswa->update(['user_id' => $user->id]);
        }

        // Login user secara otomatis setelah registrasi
        Auth::login($user);

        // Redirect ke halaman utama
        return redirect('/');
    }

    /**
     * Memproses logout pengguna
     * Menghapus session dan mengarahkan ke halaman login
     * 
     * @param Request $request - Data request untuk invalidasi session
     * @return \Illuminate\Http\RedirectResponse - Redirect ke halaman login
     */
    public function logout(Request $request)
    {
        // Logout user menggunakan Auth facade
        Auth::logout();
        
        // Invalidasi session saat ini
        $request->session()->invalidate();
        
        // Regenerate CSRF token untuk keamanan
        $request->session()->regenerateToken();

        // Redirect ke halaman beranda setelah logout
        return redirect('/')->with('success', 'Anda berhasil logout!');
    }
}
