<?php

namespace Database\Seeders;

use App\Models\Mapel;
use App\Models\Jadwal;
use App\Models\Nilai;
use App\Models\Absensi;
use App\Models\Guru;
use App\Models\Kelas;
use App\Models\Siswa;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class AkademikSeeder extends Seeder
{
    /**
     * Jalankan seeder untuk menambahkan data akademik sample.
     * Data: mata pelajaran, jadwal VII-A, nilai & absensi siswa Ani.
     */
    public function run(): void
    {
        // 1. SEED MAPEL (Mata Pelajaran) - 10 mata pelajaran SMP
        $mapelData = [
            ['kode' => 'MTK', 'nama' => 'Matematika', 'kkm' => 75, 'kategori' => 'umum'],
            ['kode' => 'BIN', 'nama' => 'Bahasa Indonesia', 'kkm' => 70, 'kategori' => 'umum'],
            ['kode' => 'IPA', 'nama' => 'Ilmu Pengetahuan Alam', 'kkm' => 75, 'kategori' => 'ipa'],
            ['kode' => 'IPS', 'nama' => 'Ilmu Pengetahuan Sosial', 'kkm' => 70, 'kategori' => 'ips'],
            ['kode' => 'PAI', 'nama' => 'Pendidikan Agama Islam', 'kkm' => 80, 'kategori' => 'agama'],
            ['kode' => 'PPKN', 'nama' => 'Pendidikan Pancasila & Kewarganegaraan', 'kkm' => 75, 'kategori' => 'umum'],
            ['kode' => 'SBD', 'nama' => 'Seni Budaya dan Prakarya', 'kkm' => 70, 'kategori' => 'seni'],
            ['kode' => 'PJOK', 'nama' => 'Penjaskes', 'kkm' => 75, 'kategori' => 'umum'],
            ['kode' => 'BING', 'nama' => 'Bahasa Inggris', 'kkm' => 70, 'kategori' => 'umum'],
            ['kode' => 'INF', 'nama' => 'Informatika', 'kkm' => 75, 'kategori' => 'ipa'],
        ];

        foreach ($mapelData as $data) {
            Mapel::firstOrCreate(
                ['kode' => $data['kode']],
                $data
            );
        }

        echo "✅ 10 Mata Pelajaran ditambahkan\n";

        // Ambil ID dependencies (existing from DatabaseSeeder)
        $guru = Guru::where('nip', '1234567890')->first(); // Budi
        $kelas = Kelas::where('nama', 'VII-A')->first();
        $siswa = Siswa::where('nis', '12345')->first(); // Ani

        if (!$guru || !$kelas || !$siswa) {
            echo "❌ Error: Guru/Kelas/Siswa tidak ditemukan. Jalankan DatabaseSeeder dulu.\n";
            return;
        }

        $guruId = $guru->id;
        $kelasId = $kelas->id;
        $siswaId = $siswa->id;

        // 2. SEED JADWAL - 12 jadwal untuk Kelas VII-A (Senin-Jumat, 07:00-13:00)
        $jadwalData = [
            // Senin
            ['hari' => 'Senin', 'jam_mulai' => '07:00:00', 'jam_selesai' => '08:00:00', 'mapel_kode' => 'MTK'],
            ['hari' => 'Senin', 'jam_mulai' => '08:10:00', 'jam_selesai' => '09:10:00', 'mapel_kode' => 'BIN'],
            ['hari' => 'Senin', 'jam_mulai' => '09:20:00', 'jam_selesai' => '10:20:00', 'mapel_kode' => 'IPA'],
            // Selasa
            ['hari' => 'Selasa', 'jam_mulai' => '07:00:00', 'jam_selesai' => '08:00:00', 'mapel_kode' => 'IPS'],
            ['hari' => 'Selasa', 'jam_mulai' => '08:10:00', 'jam_selesai' => '09:10:00', 'mapel_kode' => 'PAI'],
            ['hari' => 'Selasa', 'jam_mulai' => '09:20:00', 'jam_selesai' => '10:20:00', 'mapel_kode' => 'PPKN'],
            // Rabu
            ['hari' => 'Rabu', 'jam_mulai' => '07:00:00', 'jam_selesai' => '08:00:00', 'mapel_kode' => 'SBD'],
            ['hari' => 'Rabu', 'jam_mulai' => '08:10:00', 'jam_selesai' => '09:10:00', 'mapel_kode' => 'PJOK'],
            ['hari' => 'Rabu', 'jam_mulai' => '09:20:00', 'jam_selesai' => '10:20:00', 'mapel_kode' => 'BING'],
            // Kamis
            ['hari' => 'Kamis', 'jam_mulai' => '07:00:00', 'jam_selesai' => '08:00:00', 'mapel_kode' => 'INF'],
            ['hari' => 'Kamis', 'jam_mulai' => '08:10:00', 'jam_selesai' => '09:10:00', 'mapel_kode' => 'MTK'],
            // Jumat
            ['hari' => 'Jumat', 'jam_mulai' => '07:00:00', 'jam_selesai' => '08:00:00', 'mapel_kode' => 'BIN'],
        ];

        foreach ($jadwalData as $data) {
            $mapel = Mapel::where('kode', $data['mapel_kode'])->first();
            if ($mapel) {
                Jadwal::firstOrCreate(
                    [
                        'kelas_id' => $kelasId,
                        'mapel_id' => $mapel->id,
                        'guru_id' => $guruId,
                        'hari' => $data['hari'],
                        'jam_mulai' => $data['jam_mulai'],
                        'jam_selesai' => $data['jam_selesai'],
                    ]
                );
            }
        }

        echo "✅ 12 Jadwal Pelajaran VII-A ditambahkan\n";

        // 3. SEED NILAI - 24 nilai untuk Ani (8 mapel x 3 jenis x 1 semester)
        $nilaiSubjects = ['MTK', 'BIN', 'IPA', 'IPS', 'PAI', 'PPKN', 'BING', 'INF'];
        $jenisList = ['tugas', 'uts', 'uas'];
        $semester = 'Ganjil 2026/2027';

        foreach ($nilaiSubjects as $kode) {
            $mapel = Mapel::where('kode', $kode)->first();
            if ($mapel) {
                foreach ($jenisList as $jenis) {
                    $nilaiAngka = rand(65, 98); // Nilai realistis 65-98 (C ke A)
                    Nilai::firstOrCreate(
                        [
                            'siswa_id' => $siswaId,
                            'mapel_id' => $mapel->id,
                            'guru_id' => $guruId,
                            'jenis' => $jenis,
                            'semester' => $semester,
                        ],
                        [
                            'nilai' => $nilaiAngka,
                            'keterangan' => "Nilai {$jenis} {$kode} - Grade " . Nilai::gradeFromNilai($nilaiAngka),
                        ]
                    );
                }
            }
        }

        echo "✅ 24 Nilai siswa Ani ditambahkan (Ganjil 2026/2027)\n";

        // 4. SEED ABSENSI - 10 absensi sample untuk Ani (Januari 2026)
        $absensiData = [
            ['tanggal' => '2026-01-06', 'status' => 'hadir', 'keterangan' => 'Hadir tepat waktu'],
            ['tanggal' => '2026-01-07', 'status' => 'sakit', 'keterangan' => 'Izin sakit flu'],
            ['tanggal' => '2026-01-08', 'status' => 'hadir', 'keterangan' => 'Hadir'],
            ['tanggal' => '2026-01-09', 'status' => 'izin', 'keterangan' => 'Izin keluarga'],
            ['tanggal' => '2026-01-10', 'status' => 'hadir', 'keterangan' => 'Hadir'],
            ['tanggal' => '2026-01-13', 'status' => 'alpha', 'keterangan' => 'Tanpa keterangan'],
            ['tanggal' => '2026-01-14', 'status' => 'hadir', 'keterangan' => 'Hadir'],
            ['tanggal' => '2026-01-15', 'status' => 'sakit', 'keterangan' => 'Sakit demam'],
            ['tanggal' => '2026-01-16', 'status' => 'hadir', 'keterangan' => 'Hadir'],
            ['tanggal' => '2026-01-17', 'status' => 'hadir', 'keterangan' => 'Hadir penuh'],
        ];

        foreach ($absensiData as $data) {
            Absensi::firstOrCreate(
                [
                    'siswa_id' => $siswaId,
                    'tanggal' => $data['tanggal'],
                ],
                $data
            );
        }

        echo "✅ 10 Data Absensi Ani ditambahkan\n";
        echo "🎉 SEEDING DATA AKADEMIK SELESAI! Jalankan 'php artisan db:seed' untuk melihat hasil.\n";
    }
}

