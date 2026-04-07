<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Siswa;
use App\Models\Guru;
use App\Models\Kelas;
use App\Models\Mapel;
use App\Models\Pengumuman;
use App\Models\AbsensiGuru;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Cek jika admin belum ada, baru buat
        $adminUser = User::firstOrCreate(
            ['email' => env('ADMIN_EMAIL', 'admin@sekolah.local')],
            [
                'name' => env('ADMIN_NAME', 'Administrator Sekolah'),
                'password' => Hash::make(env('ADMIN_PASSWORD', 'AdminSekolah2024!')),
                'role' => 'admin',
                'is_approved' => true,
                'approved_by' => 1,
                'approved_at' => now(),
            ]
        );

        // Cek jika guru belum ada
$guruUser = User::firstOrCreate(
            ['email' => 'budi@smpngoyage.sch.id'],
            [
                'name' => 'Budi Guru',
                'password' => Hash::make('password'),
                'role' => 'guru',
                'is_approved' => true,
                'approved_by' => 1,
                'approved_at' => now(),
            ]
        );

        // Create Guru jika belum ada
        $guru = Guru::firstOrCreate(
            ['nip' => '1234567890'],
            [
                'nama' => 'Budi Guru',
                'alamat' => 'Jl. Guru No. 1',
                'no_telp' => '081234567890',
                'jk' => 'L',
                'user_id' => $guruUser->id,
            ]
        );

        // Create Mapel jika belum ada
        $mapel1 = Mapel::firstOrCreate(
            ['kode' => 'MTK'],
            ['nama' => 'Matematika', 'kkm' => 75, 'kategori' => 'umum']
        );
        
        // Update guru with mapel
        if ($guru->mapel_id === null) {
            $guru->update(['mapel_id' => $mapel1->id]);
        }

        // Create Kelas jika belum ada
        $kelas7a = Kelas::firstOrCreate(
            ['nama' => 'VII-A'],
            ['tingkat' => 'VII', 'kategori' => 'umum', 'walikelas_id' => $guru->id]
        );

        // Create Siswa User jika belum ada
$siswaUser = User::firstOrCreate(
            ['email' => 'ani@smpngoyage.sch.id'],
            [
                'name' => 'Ani Siswa',
                'password' => Hash::make('password'),
                'role' => 'siswa',
                'is_approved' => true,
                'approved_by' => 1,
                'approved_at' => now(),
            ]
        );

        // Create Siswa jika belum ada
        $siswa = Siswa::firstOrCreate(
            ['nis' => '12345'],
            [
                'nama' => 'Ani Siswa',
                'alamat' => 'Jl. Siswa No. 1',
                'no_telp' => '081234567891',
                'jk' => 'P',
                'user_id' => $siswaUser->id,
                'kelas_id' => $kelas7a->id,
            ]
        );

        // Create Pengumumans jika belum ada (cek berdasarkan judul)
$berita1 = Pengumuman::firstOrCreate(
            ['judul' => 'Selamat Datang di SMPN_GOYAGE'],
            [
'isi' => 'SMPN_GOYAGE adalah sekolah menengah pertama yang berkomitmen untuk memberikan pendidikan terbaik bagi generasi muda.',
                'kategori' => 'berita',
                'tgl_post' => now(),
                'user_id' => $adminUser->id,
                'author' => 'Admin',
                'status' => 'published',
            ]
        );

        $berita2 = Pengumuman::firstOrCreate(
            ['judul' => 'Jadwal Ujian Tengah Semester'],
            [
                'isi' => 'Jadwal ujian tengah semester akan dimulai pada minggu depan. Seluruh siswa diharapkan mempersiapkan diri dengan baik.',
                'kategori' => 'pengumuman',
                'tgl_post' => now()->subDays(2),
                'user_id' => $adminUser->id,
                'author' => 'Admin',
                'status' => 'published',
            ]
        );

        $berita3 = Pengumuman::firstOrCreate(
            ['judul' => ' Kegiatan Extrakurikuler Baru'],
            [
                'isi' => 'SMPN KUTIME membuka pendaftaran ekstrakurikuler baru termasuk robotik, debat, dan paduan suara.',
                'kategori' => 'sekolah',
                'tgl_post' => now()->subDays(5),
                'user_id' => $adminUser->id,
                'author' => 'Admin',
                'status' => 'published',
            ]
        );

        // Create sample Absensi Guru for testing
        $absensiGuru = AbsensiGuru::firstOrCreate(
            ['guru_id' => $guru->id, 'tanggal' => Carbon::today()],
            [
                'hari' => Carbon::today()->locale('id')->dayName,
                'status' => 'hadir',
                'keterangan' => 'Absensi otomatis dibuat untuk testing',
            ]
        );

        echo "✅ Database seeding selesai!\n";
        echo "📧 Akun Admin: " . env('ADMIN_EMAIL', 'admin@sekolah.local') . " / " . env('ADMIN_PASSWORD', 'AdminSekolah2024!') . "\n";
    }
}

