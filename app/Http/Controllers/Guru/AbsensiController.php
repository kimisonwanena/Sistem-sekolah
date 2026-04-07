<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\Guru;
use App\Models\Jadwal;
use App\Models\Kelas;
use App\Models\Mapel;
use App\Models\Siswa;
use Illuminate\Http\Request;

class AbsensiController extends Controller
{
    public function index(Request $request)
    {
        $guru = Guru::where('user_id', auth()->id())->first();
        
        if (!$guru) {
            return redirect()->route('guru.dashboard')->with('error', 'Data guru tidak ditemukan');
        }
        
        $jadwal = Jadwal::with(['kelas', 'mapel'])->where('guru_id', $guru->id)->get();
        
        $absensis = Absensi::with(['siswa', 'jadwal.mapel']);
        
        if ($request->jadwal_id) {
            $absensis = $absensis->where('jadwal_id', $request->jadwal_id);
        }
        
        $absensis = $absensis->orderBy('tanggal', 'desc')->get();
        
        return view('guru.absensi.index', compact('absensis', 'jadwal'));
    }

    /**
     * Show form to create attendance by selecting class and subject directly
     */
    public function create(Request $request)
    {
        $guru = Guru::where('user_id', auth()->id())->first();
        
        if (!$guru) {
            return redirect()->route('guru.dashboard')->with('error', 'Data guru tidak ditemukan');
        }
        
        // Get all classes grouped by category
        $kelasUmum = Kelas::where('kategori', 'umum')->get();
        $kelasIps = Kelas::where('kategori', 'ips')->get();
        $kelasIpa = Kelas::where('kategori', 'ipa')->get();
        
        // Get all subjects grouped by category
        $mapelUmum = Mapel::where('kategori', 'umum')->get();
        $mapelIps = Mapel::where('kategori', 'ips')->get();
        $mapelIpa = Mapel::where('kategori', 'ipa')->get();
        
        // Get existing jadwal for this guru
        $jadwal = Jadwal::with(['kelas', 'mapel'])->where('guru_id', $guru->id)->get();
        
        $siswas = [];
        $selectedKelas = null;
        $selectedMapel = null;
        $selectedKategori = $request->kategori_kelas ?? 'umum';
        
        // Handle class selection from dashboard quick buttons
        if ($request->kategori_kelas && !$request->kelas_id) {
            // Auto-select first kelas based on kategori from dashboard
            if ($request->kategori_kelas == 'umum' && $kelasUmum->isNotEmpty()) {
                $selectedKelas = $kelasUmum->first();
            } elseif ($request->kategori_kelas == 'ips' && $kelasIps->isNotEmpty()) {
                $selectedKelas = $kelasIps->first();
            } elseif ($request->kategori_kelas == 'ipa' && $kelasIpa->isNotEmpty()) {
                $selectedKelas = $kelasIpa->first();
            }
            
            if ($selectedKelas) {
                $siswas = Siswa::where('kelas_id', $selectedKelas->id)->get();
            }
        }
        // Handle manual class selection
        elseif ($request->kelas_id) {
            $selectedKelas = Kelas::find($request->kelas_id);
            if ($selectedKelas) {
                $selectedKategori = $selectedKelas->kategori;
                $siswas = Siswa::where('kelas_id', $selectedKelas->id)->get();
            }
        }
        
        // Handle mapel selection
        if ($request->mapel_id) {
            $selectedMapel = Mapel::find($request->mapel_id);
        }
        
        return view('guru.absensi.create', compact(
            'kelasUmum', 'kelasIps', 'kelasIpa',
            'mapelUmum', 'mapelIps', 'mapelIpa',
            'jadwal', 'siswas', 'selectedKelas', 'selectedMapel',
            'selectedKategori'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'jadwal_id' => 'required',
            'tanggal' => 'required|date',
            'hari' => 'required',
            'absensi' => 'required|array',
            'absensi.*.siswa_id' => 'required|exists:siswa,id',
            'absensi.*.status' => 'required|in:hadir,sakit,izin,alpha',
        ], [
            'absensi.required' => 'Pilih setidaknya satu siswa',
            'absensi.*.status.required' => 'Status absensi wajib diisi',
        ]);

        $tanggal = $request->tanggal;
        $hari = $request->hari;
        $jadwal_id = $request->jadwal_id;
        
        // Find or create jadwal
        $jadwal = Jadwal::where('id', $jadwal_id)->first();
        
        // If jadwal doesn't exist with this ID format, create a temporary one
        if (!$jadwal && strpos($jadwal_id, '-') !== false) {
            // Format: kelas_id-mapel_id
            $parts = explode('-', $jadwal_id);
            $kelas_id = $parts[0];
            $mapel_id = $parts[1];
            
            // Find existing jadwal or create new one
            $jadwal = Jadwal::where('kelas_id', $kelas_id)
                ->where('mapel_id', $mapel_id)
                ->where('guru_id', Guru::where('user_id', auth()->id())->first()?->id)
                ->first();
            
            if (!$jadwal) {
                $jadwal = Jadwal::create([
                    'kelas_id' => $kelas_id,
                    'mapel_id' => $mapel_id,
                    'guru_id' => Guru::where('user_id', auth()->id())->first()?->id,
                    'hari' => $hari,
                    'jam_mulai' => '07:00',
                    'jam_selesai' => '08:00',
                ]);
            }
        }
        
        $count = 0;
        foreach ($request->absensi as $data) {
            // Check if attendance already exists for this student on this date
            $existingAbsensi = Absensi::where('siswa_id', $data['siswa_id'])
                ->where('tanggal', $tanggal)
                ->where('jadwal_id', $jadwal->id)
                ->first();
            
            if ($existingAbsensi) {
                // Update existing attendance
                $existingAbsensi->update([
                    'status' => $data['status'],
                    'keterangan' => $data['keterangan'] ?? null,
                ]);
            } else {
                // Create new attendance
                Absensi::create([
                    'siswa_id' => $data['siswa_id'],
                    'jadwal_id' => $jadwal->id,
                    'tanggal' => $tanggal,
                    'hari' => $hari,
                    'status' => $data['status'],
                    'keterangan' => $data['keterangan'] ?? null,
                ]);
            }
            $count++;
        }

        return redirect()->route('guru.absensi.index')->with('success', 'Absensi berhasil disimpan untuk ' . $count . ' siswa');
    }

    public function edit(Absensi $absensi)
    {
        $guru = Guru::where('user_id', auth()->id())->first();
        
        if (!$guru) {
            return redirect()->route('guru.dashboard')->with('error', 'Data guru tidak ditemukan');
        }
        
        $jadwal = Jadwal::with(['kelas', 'mapel'])->where('guru_id', $guru->id)->get();
        
        // Get all students from the classes taught by this teacher
        $kelasIds = $jadwal->pluck('kelas_id')->unique();
        $siswas = Siswa::whereIn('kelas_id', $kelasIds)->get();
        
        return view('guru.absensi.edit', compact('absensi', 'jadwal', 'siswas'));
    }

    public function update(Request $request, Absensi $absensi)
    {
        $request->validate([
            'siswa_id' => 'required|exists:siswa,id',
            'tanggal' => 'required|date',
            'hari' => 'required',
            'status' => 'required|in:hadir,sakit,izin,alpha',
            'keterangan' => 'nullable|string',
        ]);

        $absensi->update($request->all());

        return redirect()->route('guru.absensi.index')->with('success', 'Absensi berhasil diperbarui');
    }

    public function destroy(Absensi $absensi)
    {
        $absensi->delete();
        return redirect()->route('guru.absensi.index')->with('success', 'Absensi berhasil dihapus');
    }
}
