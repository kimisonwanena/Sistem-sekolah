<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ProfilController extends Controller
{
    public function index()
    {
        // Mengambil data siswa berdasarkan user yang login
        $siswa = Siswa::where('user_id', auth()->id())->first();
        
        // Jika siswa tidak ditemukan, coba cari berdasarkan nama user
        if (!$siswa) {
            $user = auth()->user();
            $siswa = Siswa::where('nama', $user->name)->first();
            
            // Jika ditemukan, update user_id
            if ($siswa && !$siswa->user_id) {
                $siswa->update(['user_id' => $user->id]);
            }
        }
        
        // Jika masih tidak ditemukan, tampilkan pesan
        if (!$siswa) {
            return view('siswa.profil.index', [
                'siswa' => null,
                'error' => 'Data siswa tidak ditemukan. Silakan hubungi administrator untuk menghubungkan akun Anda dengan data siswa.'
            ]);
        }
        
        return view('siswa.profil.index', compact('siswa'));
    }

    public function update(Request $request)
    {
        // Mengambil data siswa berdasarkan user yang login
        $siswa = Siswa::where('user_id', auth()->id())->first();
        
        // Jika tidak ditemukan, coba cari berdasarkan nama
        if (!$siswa) {
            $user = auth()->user();
            $siswa = Siswa::where('nama', $user->name)->first();
            
            // Jika ditemukan, update user_id
            if ($siswa && !$siswa->user_id) {
                $siswa->update(['user_id' => $user->id]);
            }
        }
        
        // Jika data siswa tidak ditemukan
        if (!$siswa) {
            return redirect()->route('siswa.profil.index')->with('error', 'Data siswa tidak ditemukan. Silakan hubungi administrator.');
        }
        
        // Validasi untuk semua field
        $request->validate([
            'alamat' => 'nullable|string',
            'no_telp' => 'nullable|string|max:20',
            'tgl_lahir' => 'nullable|date',
            'tempat_lahir' => 'nullable|string|max:100',
            'jk' => 'nullable|in:L,P',
            'agama' => 'nullable|string|max:50',
            'nik' => 'nullable|string|max:20',
            'rt' => 'nullable|string|max:10',
            'rw' => 'nullable|string|max:10',
            'dusun' => 'nullable|string|max:100',
            'kecamatan' => 'nullable|string|max:100',
            'kode_pos' => 'nullable|string|max:10',
            'jenis_tinggal' => 'nullable|string|max:50',
            
            // Data Ayah
            'nama_ayah' => 'nullable|string|max:100',
            'nik_ayah' => 'nullable|string|max:20',
            'tahun_lahir_ayah' => 'nullable|integer|min:1950|max:2015',
            'jenjang_pendidikan_ayah' => 'nullable|string|max:50',
            'pekerjaan_ayah' => 'nullable|string|max:100',
            'pendapatan_ayah' => 'nullable|numeric|min:0',
            
            // Data Ibu
            'nama_ibu' => 'nullable|string|max:100',
            'nik_ibu' => 'nullable|string|max:20',
            'tahun_lahir_ibu' => 'nullable|integer|min:1950|max:2015',
            'jenjang_pendidikan_ibu' => 'nullable|string|max:50',
            'pekerjaan_ibu' => 'nullable|string|max:100',
            'pendapatan_ibu' => 'nullable|numeric|min:0',
            
            // Foto
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);
        
        // Siapkan data untuk diupdate (kecuali foto)
        $data = $request->except(['foto', 'submit_type', '_token', '_method']);
        
        // Handle foto upload jika ada
        if ($request->hasFile('foto')) {
            // Delete old foto if exists
            if ($siswa->foto && Storage::disk('public')->exists($siswa->foto)) {
                Storage::disk('public')->delete($siswa->foto);
            }
            
            // Store new foto
            $foto = $request->file('foto');
            $fotoName = time() . '_' . $siswa->nis . '.' . $foto->getClientOriginalExtension();
            $fotoPath = $foto->storeAs('siswa', $fotoName, 'public');
            $data['foto'] = $fotoPath;
        }
        
        // Update data siswa ke database
        $siswa->update($data);
        
        // Redirect dengan pesan sukses
        return redirect()->route('siswa.profil.index')->with('success', 'Profil dan data orang tua berhasil disimpan!');
    }
}

