<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use App\Models\Absensi;
use App\Models\Nilai;
use App\Models\Materi;
use App\Models\Jadwal;
use App\Models\Pengumuman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class DashboardController extends Controller
{
    public function index()
    {
        $siswa = Siswa::where('user_id', auth()->id())->first();
        
        // Enhanced auto-linking logic
        if (!$siswa) {
            $user = auth()->user();
            Log::info("Auto-link attempt for user: {$user->name} (ID: {$user->id})");
            
            // Priority 1: Exact NIS match (if user has nis)
            if (isset($user->nis) && $user->nis) {
                $siswa = Siswa::where('nis', $user->nis)->first();
                Log::info("NIS match: " . ($siswa ? "✅ Found {$siswa->nama}" : '❌ No NIS match'));
            }
            
            // Priority 2: Exact name match
            if (!$siswa) {
                $siswa = Siswa::where('nama', $user->name)->first();
                Log::info("Name match: " . ($siswa ? "✅ Found {$siswa->nama}" : '❌ No name match'));
            }
            
            // Priority 3: Fuzzy name match (LIKE %name%)
            if (!$siswa) {
                $siswa = Siswa::where('nama', 'like', '%' . $user->name . '%')
                    ->whereNull('user_id')
                    ->first();
                Log::info("Fuzzy match: " . ($siswa ? "✅ Found {$siswa->nama}" : '❌ No fuzzy match'));
            }
            
            // Auto-link if found
            if ($siswa && !$siswa->user_id) {
                $siswa->update(['user_id' => $user->id]);
                $user->update(['name' => $siswa->nama]); // Sync name
                Log::info("🔗 Auto-linked: Siswa {$siswa->nama} -> User {$user->id}");
            }
        }
        
        // Final check with clear error message
        if (!$siswa) {
            \Log::warning("Dashboard access denied - No siswa linked to user {$user->id}");
            return view('siswa.dashboard', [
                'siswa' => null,
                'error' => 'Data siswa tidak ditemukan. Silakan hubungi administrator untuk menghubungkan akun Anda dengan data siswa.',
                'total_absensi' => 0,
                'absensi_hadir' => 0,
                'rata_nilai' => 0,
                'total_materi' => 0,
                'total_jadwal' => 0,
                'pengumuman_terbaru' => collect([]),
                'wali_kelas' => null
            ]);
        }
        
        // Ambil data statistik untuk siswa
        $total_absensi = Absensi::where('siswa_id', $siswa->id)->count();
        $absensi_hadir = Absensi::where('siswa_id', $siswa->id)->where('status', 'hadir')->count();
        $rata_nilai = Nilai::where('siswa_id', $siswa->id)->avg('nilai') ?: 0;
        
        \Illuminate\Support\Facades\Log::info('Dashboard - Siswa ID: ' . ($siswa->id ?? 'NULL') . ', Rata Nilai: ' . $rata_nilai);
        
        // Total materi - hitung semua materi atau berdasarkan mapel yangdiajarkan di kelas siswa
        if ($siswa->kelas_id) {

            $total_materi = Materi::count(); // Hitung semua materi
            $total_jadwal = Jadwal::where('kelas_id', $siswa->kelas_id)->count();
        } else {
            $total_materi = 0;
            $total_jadwal = 0;
        }
        
        // Ambil pengumuman terbaru (5 terbaru)
        $pengumuman_terbaru = Pengumuman::where('status', 'aktif')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
        
        // Ambil info wali kelas
        $wali_kelas = null;
        if ($siswa->kelas && $siswa->kelas->wali_kelas) {
            $wali_kelas = $siswa->kelas->wali_kelas;
        }
        
        return view('siswa.dashboard', compact(
            'siswa',
            'total_absensi',
            'absensi_hadir',
            'rata_nilai',
            'total_materi',
            'total_jadwal',
            'pengumuman_terbaru',
            'wali_kelas'
        ));
    }
}
