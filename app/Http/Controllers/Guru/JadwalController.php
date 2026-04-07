<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Guru;
use App\Models\Jadwal;
use App\Models\Kelas;
use App\Models\Mapel;
use Illuminate\Http\Request;

class JadwalController extends Controller
{
    public function index()
    {
        $guru = Guru::where('user_id', auth()->id())->first();
        
        if (!$guru) {
            return redirect()->route('beranda')->with('error', 'Data guru tidak ditemukan. Silakan hubungi administrator.');
        }
        
        $jadwal = Jadwal::with(['kelas', 'mapel'])->where('guru_id', $guru->id)->get();
        
        return view('guru.jadwal.index', compact('jadwal', 'guru'));
    }

    public function create()
    {
        $guru = Guru::where('user_id', auth()->id())->first();
        
        if (!$guru) {
            return redirect()->route('beranda')->with('error', 'Data guru tidak ditemukan. Silakan hubungi administrator.');
        }
        
        $kelas = Kelas::all();
        $mapels = Mapel::all();
        
        return view('guru.jadwal.create', compact('kelas', 'mapels', 'guru'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kelas_id' => 'required',
            'mapel_id' => 'required',
            'hari' => 'required',
            'jam_mulai' => 'required',
            'jam_selesai' => 'required',
        ]);

        $guru = Guru::where('user_id', auth()->id())->first();

        if (!$guru) {
            return redirect()->route('beranda')->with('error', 'Data guru tidak ditemukan. Silakan hubungi administrator.');
        }

        Jadwal::create([
            'guru_id' => $guru->id,
            'kelas_id' => $request->kelas_id,
            'mapel_id' => $request->mapel_id,
            'hari' => $request->hari,
            'jam_mulai' => $request->jam_mulai,
            'jam_selesai' => $request->jam_selesai,
        ]);

        return redirect()->route('guru.jadwal.index')->with('success', 'Jadwal berhasil ditambahkan');
    }

    public function edit($id)
    {
        $guru = Guru::where('user_id', auth()->id())->first();
        
        if (!$guru) {
            return redirect()->route('beranda')->with('error', 'Data guru tidak ditemukan. Silakan hubungi administrator.');
        }
        
        $jadwal = Jadwal::where('guru_id', $guru->id)->findOrFail($id);
        $kelas = Kelas::all();
        $mapels = Mapel::all();
        
        return view('guru.jadwal.edit', compact('jadwal', 'kelas', 'mapels', 'guru'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'kelas_id' => 'required',
            'mapel_id' => 'required',
            'hari' => 'required',
            'jam_mulai' => 'required',
            'jam_selesai' => 'required',
        ]);

        $guru = Guru::where('user_id', auth()->id())->first();
        
        if (!$guru) {
            return redirect()->route('beranda')->with('error', 'Data guru tidak ditemukan. Silakan hubungi administrator.');
        }
        
        $jadwal = Jadwal::where('guru_id', $guru->id)->findOrFail($id);

        $jadwal->update([
            'kelas_id' => $request->kelas_id,
            'mapel_id' => $request->mapel_id,
            'hari' => $request->hari,
            'jam_mulai' => $request->jam_mulai,
            'jam_selesai' => $request->jam_selesai,
        ]);

        return redirect()->route('guru.jadwal.index')->with('success', 'Jadwal berhasil diperbarui');
    }

    public function destroy($id)
    {
        $guru = Guru::where('user_id', auth()->id())->first();
        
        if (!$guru) {
            return redirect()->route('beranda')->with('error', 'Data guru tidak ditemukan. Silakan hubungi administrator.');
        }
        
        $jadwal = Jadwal::where('guru_id', $guru->id)->findOrFail($id);
        
        $jadwal->delete();

        return redirect()->route('guru.jadwal.index')->with('success', 'Jadwal berhasil dihapus');
    }
}
