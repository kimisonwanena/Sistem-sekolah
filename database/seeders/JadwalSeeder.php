<?php

namespace Database\Seeders;

use App\Models\Mapel;
use App\Models\Jadwal;
use App\Models\Guru;
use App\Models\Kelas;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class JadwalSeeder extends Seeder
{
    public function run(): void
    {
        // Pastikan mapel ada
        $this->call(AkademikSeeder::class);

        // Kelas IPA/IPS berbeda
$kelasList = [
            ['nama' => '1-IPA', 'tingkat' => '1', 'kategori' => 'IPA'],
            ['nama' => '1-IPS', 'tingkat' => '1', 'kategori' => 'IPS'],
            ['nama' => '2-IPA', 'tingkat' => '2', 'kategori' => 'IPA'],
            ['nama' => '2-IPS', 'tingkat' => '2', 'kategori' => 'IPS'],
            ['nama' => '3-IPA', 'tingkat' => '3', 'kategori' => 'IPA'],
            ['nama' => '3-IPS', 'tingkat' => '3', 'kategori' => 'IPS'],
        ];

        $kelasIds = [];
        foreach ($kelasList as $data) {
            $kelas = Kelas::updateOrCreate(['nama' => $data['nama']], $data);
            $kelasIds[$data['nama']] = $kelas->id;
        }

        // Guru dengan user_id
        $guruAccounts = [
            ['nip' => 'G0001', 'nama' => 'Budi Guru IPA', 'email' => 'budi.ipa@school.id'],
            ['nip' => 'G0002', 'nama' => 'Siti Guru IPS', 'email' => 'siti.ips@school.id'],
            ['nip' => 'G0003', 'nama' => 'Ahmad Guru Matematika', 'email' => 'ahmad.mtk@school.id'],
            ['nip' => 'G0004', 'nama' => 'Fatimah Guru IPS', 'email' => 'fatimah.ips@school.id'],
        ];

        foreach ($guruAccounts as $g) {
            $user = User::firstOrCreate(
                ['email' => $g['email']],
                [
                    'name' => $g['nama'],
                    'password' => Hash::make('password'),
                    'role' => 'guru',
                ]
            );
            
            Guru::updateOrCreate(
                ['nip' => $g['nip']],
                ['nama' => $g['nama'], 'user_id' => $user->id]
            );
        }

        $gurus = Guru::all();

        // Jadwal IPA (lebih banyak IPA/MTK/INF)
        $jadwalIPA = [
            ['hari' => 'Senin', 'jam_mulai' => '07:00', 'mapel_kode' => 'MTK'],
            ['hari' => 'Senin', 'jam_mulai' => '08:10', 'mapel_kode' => 'IPA'],
            ['hari' => 'Senin', 'jam_mulai' => '09:20', 'mapel_kode' => 'INF'],
            ['hari' => 'Senin', 'jam_mulai' => '10:30', 'mapel_kode' => 'BIN'],
            ['hari' => 'Selasa', 'jam_mulai' => '07:00', 'mapel_kode' => 'IPA'],
            ['hari' => 'Selasa', 'jam_mulai' => '08:10', 'mapel_kode' => 'MTK'],
            ['hari' => 'Selasa', 'jam_mulai' => '09:20', 'mapel_kode' => 'PJOK'],
        ];

        // Jadwal IPS (lebih banyak IPS/PPKN/SBD)
        $jadwalIPS = [
            ['hari' => 'Senin', 'jam_mulai' => '07:00', 'mapel_kode' => 'IPS'],
            ['hari' => 'Senin', 'jam_mulai' => '08:10', 'mapel_kode' => 'BIN'],
            ['hari' => 'Senin', 'jam_mulai' => '09:20', 'mapel_kode' => 'PPKN'],
            ['hari' => 'Senin', 'jam_mulai' => '10:30', 'mapel_kode' => 'SBD'],
            ['hari' => 'Selasa', 'jam_mulai' => '07:00', 'mapel_kode' => 'IPS'],
            ['hari' => 'Selasa', 'jam_mulai' => '08:10', 'mapel_kode' => 'PPKN'],
            ['hari' => 'Selasa', 'jam_mulai' => '09:20', 'mapel_kode' => 'PJOK'],
        ];

        $totalJadwal = 0;
        foreach ($kelasIds as $namaKelas => $kelasId) {
            $kategori = Kelas::find($kelasId)->kategori;
            $jadwalData = ($kategori === 'IPA') ? $jadwalIPA : $jadwalIPS;
            
            $guru = $gurus->where('nama', 'like', '%IPA%')->first() ?? $gurus->random();
            
            $count = 0;
            foreach ($jadwalData as $slot) {
                $mapel = Mapel::where('kode', $slot['mapel_kode'])->first();
                if ($mapel) {
                    Jadwal::firstOrCreate([
                        'kelas_id' => $kelasId,
                        'mapel_id' => $mapel->id,
                        'guru_id' => $guru->id,
                        'hari' => $slot['hari'],
                        'jam_mulai' => $slot['jam_mulai'] . ':00',
                        'jam_selesai' => $this->add60Min($slot['jam_mulai']) . ':00',
                    ]);
                    $count++;
                    $totalJadwal++;
                }
            }
            echo "✅ {$namaKelas} ({$kategori}): {$count} jadwal unik\n";
        }

        echo "\n🎉 **SUKSES!** Total {$totalJadwal} jadwal - **IPA & IPS BENAR-BENAR BERBEDA!** 🎉\n";
    }

    private function add60Min($time) {
        [$h, $m] = explode(':', $time);
        $minutes = ($h * 60) + (int)$m + 60;
        $newH = floor($minutes / 60);
        $newM = $minutes % 60;
        return sprintf('%02d:%02d', $newH, $newM);
    }
}
?>
