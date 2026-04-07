<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use App\Models\Kelas;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class SiswaController extends Controller
{
    public function index(Request $request)
    {
        $kelasId = $request->kelas_id;
        $siswas = Siswa::with('kelas');
        
        if ($kelasId) {
            $siswas = $siswas->where('kelas_id', $kelasId);
        }
        
        $siswas = $siswas->get();
        $kelas = Kelas::all();
        
        return view('guru.siswa.index', compact('siswas', 'kelas'));
    }

    public function create()
    {
        $kelas = Kelas::all();
        return view('guru.siswa.create', compact('kelas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nis' => 'required|unique:siswa',
            'nama' => 'required',
        ]);

        // Generate unique email from nama
        $baseEmail = Str::slug($request->nama) . '@siswa.smpnku.ac.id';
        $email = $baseEmail;
        $counter = 1;
        while (User::where('email', $email)->exists()) {
            $email = Str::slug($request->nama) . $counter . '@siswa.smpnku.ac.id';
            $counter++;
        }

        // Create user automatically
        $user = User::create([
            'name' => $request->nama,
            'email' => $email,
            'password' => Hash::make('password123'),
            'role' => 'siswa',
        ]);

        // Create siswa with user_id
        Siswa::create([
            'nis' => $request->nis,
            'nama' => $request->nama,
            'alamat' => $request->alamat,
            'no_telp' => $request->no_telp,
            'jk' => $request->jk,
            'kelas_id' => $request->kelas_id,
            'user_id' => $user->id,
        ]);

        return redirect()->route('guru.siswa.index')->with('success', 'Siswa berhasil ditambahkan dengan akun user');
    }

    public function show(Siswa $siswa)
    {
        return view('guru.siswa.show', compact('siswa'));
    }

    public function edit(Siswa $siswa)
    {
        $kelas = Kelas::all();
        return view('guru.siswa.edit', compact('siswa', 'kelas'));
    }

    public function update(Request $request, Siswa $siswa)
    {
        $request->validate([
            'nis' => 'required|unique:siswa,nis,' . $siswa->id,
            'nama' => 'required',
        ]);

        $siswa->update($request->except(['user_id']));
        
        // Update related user name if exists
        if ($siswa->user_id) {
            $user = User::find($siswa->user_id);
            if ($user) {
                $user->update(['name' => $request->nama]);
            }
        }
        
        return redirect()->route('guru.siswa.index')->with('success', 'Siswa berhasil diperbarui');
    }

    public function destroy(Siswa $siswa)
    {
        // Delete associated user
        if ($siswa->user_id) {
            User::find($siswa->user_id)?->delete();
        }
        
        $siswa->delete();
        return redirect()->route('guru.siswa.index')->with('success', 'Siswa berhasil dihapus');
    }
}
