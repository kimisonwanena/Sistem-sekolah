<?php
// Mendefinisikan namespace untuk middleware ini (folder Middleware)
namespace App\Http\Middleware;

// Mengimpor Closure untuk tipe callback
use Closure;
// Mengimpor Request untuk menangani HTTP request
use Illuminate\Http\Request;
// Mengimpor Facade Auth untuk autentikasi
use Illuminate\Support\Facades\Auth;
// Mengimpor Response untuk mengembalikan response HTTP
use Symfony\Component\HttpFoundation\Response;

/**
 * RoleMiddleware - Middleware untuk membatasi akses berdasarkan peran (role) user
 * Middleware ini memastikan hanya user dengan role tertentu yang dapat mengakses route
 * Role yang tersedia: admin, guru, siswa
 */
class RoleMiddleware
{
    /**
     * Menangani request dan memverifikasi role user
     * Jika user belum login, redirect ke halaman login
     * Jika role tidak sesuai, redirect ke dashboard masing-masing
     * 
     * @param Request $request - HTTP request yang masuk
     * @param Closure $next - Callback untuk melanjutkan request
     * @param string $role - Role yang diizinkan untuk mengakses route
     * @return Response - Response HTTP
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        // Cek apakah user sudah login
        if (!Auth::check()) {
            // Jika belum login, redirect ke halaman login
            return redirect('/login');
        }

        // Ambil data user yang sedang login
        $user = Auth::user();
        
        // Cek apakah role user sesuai dengan role yang diharapkan
        if ($user->role !== $role) {
            // Jika role tidak sesuai, redirect berdasarkan role user
            if ($user->role === 'admin') {
                // Redirect ke dashboard admin
                return redirect()->route('admin.dashboard');
            } elseif ($user->role === 'guru') {
                // Redirect ke dashboard guru
                return redirect()->route('guru.dashboard');
            } elseif ($user->role === 'siswa') {
                // Redirect ke dashboard siswa
                return redirect()->route('siswa.dashboard');
            }
            
            // Redirect ke halaman login jika role tidak dikenali
            return redirect('/login');
        }

        // Jika role sesuai, lanjutkan request ke controller
        return $next($request);
    }
}
