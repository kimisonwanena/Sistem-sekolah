<?php
// Mendefinisikan namespace untuk controller ini (folder Siswa)
namespace App\Http\Controllers\Siswa;

// Mengimpor Controller dasar dari Laravel
use App\Http\Controllers\Controller;
// Mengimpor model Nilai untuk interaksi dengan tabel nilai
use App\Models\Nilai;
// Mengimpor model Siswa untuk interaksi dengan tabel siswa
use App\Models\Siswa;
// Mengimpor Request untuk menangani input dari pengguna
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

/**
 * NilaiController - Controller untuk melihat nilai siswa & RAPOT
 * Siswa hanya dapat melihat nilai mereka sendiri (read-only)
 * Rapot: grouped by mapel, semester filter, stats & final grades
 */
class NilaiController extends Controller
{
    /**
     * Menampilkan daftar nilai siswa yang login
     * Hanya menampilkan nilai milik siswa tersebut
     * Dapat difilter berdasarkan semester
     * 
     * @param Request $request - Data request untuk filter semester
     * @return \Illuminate\View\View - View daftar nilai
     */
    public function index(Request $request)
    {
        // Mengambil data siswa berdasarkan user yang login
        $siswa = Siswa::where('user_id', auth()->id())->first();
        
        // Enhanced auto-linking logic (same as DashboardController)
        if (!$siswa) {
            $user = auth()->user();
            \Log::info("NilaiController Auto-link for user: {$user->name} (ID: {$user->id})");
            
            // Priority 1: Exact NIS match
            if (isset($user->nis) && $user->nis) {
                $siswa = Siswa::where('nis', $user->nis)->first();
            }
            
            // Priority 2: Exact name match
            if (!$siswa) {
                $siswa = Siswa::where('nama', $user->name)->first();
            }
            
            // Priority 3: Fuzzy name match
            if (!$siswa) {
                $siswa = Siswa::where('nama', 'like', '%' . $user->name . '%')
                    ->whereNull('user_id')
                    ->first();
            }
            
            // Auto-link
            if ($siswa && !$siswa->user_id) {
                $siswa->update(['user_id' => $user->id]);
                $user->update(['name' => $siswa->nama]);
                \Log::info("🔗 Auto-linked in NilaiController: {$siswa->nama} -> User {$user->id}");
            }
        }
        
        // Final check
        if (!$siswa) {
            \Log::warning("Nilai access denied - No siswa for user {$user->id}");
            return redirect()->route('siswa.dashboard')->with('error', 'Data siswa tidak ditemukan. Silakan hubungi administrator.');
        }
        
        // Debug: tulis ke log untuk troubleshooting
        \Log::info('Siswa ID: ' . $siswa->id . ' - User ID: ' . auth()->id());
        
// Mengambil nilai-nilai siswa dengan relasi lengkap
        $nilai = Nilai::with(['mapel', 'guru'])->where('siswa_id', $siswa->id);
        
// Filter semester case-insensitive (ganjil/genap)
        if ($request->semester) {
            $searchTerm = strtolower($request->semester);
            $nilai = $nilai->whereRaw("LOWER(semester) LIKE ?", ["%{$searchTerm}%"]);
        }
        
        $nilai = $nilai->get();
        
        // ========== RAPOT COMPUTATIONS ==========
        $semesterFilter = $request->semester ?: 'semua';
        $semesterLabel = ucfirst($semesterFilter) . ($semesterFilter == 'semua' ? ' Semester' : '');;
        
        // Group by mapel_id with stats
        $groupedNilai = $nilai->groupBy('mapel_id')->map(function ($mapelGroup, $mapelId) use ($nilai) {
            $first = $mapelGroup->first();
            $mapel = $first->mapel;
            
            // Jenis breakdown
            $jenisStats = $mapelGroup->groupBy('jenis');
            $tugasAvg = $jenisStats->get('tugas', collect())->avg('nilai') ?? 0;
            $utsAvg = $jenisStats->get('uts', collect())->avg('nilai') ?? 0;
            $uasAvg = $jenisStats->get('uas', collect())->avg('nilai') ?? 0;
            
            // Final grade: weighted (UAS 40%, UTS 30%, Tugas 30%) or simple avg
            $finalNilai = $uasAvg > 0 
                ? ($uasAvg * 0.4 + $utsAvg * 0.3 + $tugasAvg * 0.3)
                : $mapelGroup->avg('nilai');
            $finalGrade = $first->getGradeAttribute(); // Use accessor
            
            return [
                'mapel' => $mapel,
                'nilai_list' => $mapelGroup,
                'stats' => [
                    'count' => $mapelGroup->count(),
                    'avg' => round($mapelGroup->avg('nilai'), 1),
                    'tugas_avg' => round($tugasAvg, 1),
                    'uts_avg' => round($utsAvg, 1),
                    'uas_avg' => round($uasAvg, 1),
                    'final_nilai' => round($finalNilai, 1),
                    'final_grade' => $finalGrade,
                    'passed' => $finalNilai >= ($mapel->kkm ?? 70)
                ]
            ];
        });
        
        // Rapot summary
        $rapotSummary = [
            'total_subjects' => $groupedNilai->count(),
            'gpa' => $nilai->isNotEmpty() ? round($nilai->avg('nilai'), 1) : 0,
            'passed_subjects' => $groupedNilai->filter(fn($g) => $g['stats']['passed'])->count(),
            'total_nilai' => $nilai->count(),
            'tertinggi' => $nilai->max('nilai'),
            'terendah' => $nilai->min('nilai')
        ];
        
        // Debug log
        \Log::info('Rapot data prepared. Subjects: ' . $groupedNilai->count());
        
        return view('siswa.nilai.index', compact('nilai', 'siswa', 'groupedNilai', 'rapotSummary', 'semesterFilter', 'semesterLabel'));
    }

    /**
     * Menampilkan detail nilai siswa
     * Melihat detail nilai untuk nilai tertentu
     * 
     * @param Nilai $nilai - Objek nilai yang akan ditampilkan
     * @return \Illuminate\View\View - View detail nilai
     */
    public function show(Nilai $nilai)
    {
        // Menampilkan view show dan mengirim data nilai
        return view('siswa.nilai.show', compact('nilai'));
    }

    /**
     * Rapot page - Full report card view
     * Reuses index logic for data computation
     */
    public function rapot(Request $request)
    {
        return $this->index($request);
    }
}

