<?php
// Mengimpor class Migration dasar dari Laravel
use Illuminate\Database\Migrations\Migration;
// Mengimpor Blueprint untuk mendefinisikan struktur tabel
use Illuminate\Database\Schema\Blueprint;
// Mengimpor Schema untuk operasi tabel
use Illuminate\Support\Facades\Schema;
// Mengimpor DB untuk operasi query langsung
use Illuminate\Support\Facades\DB;

/**
 * Migration untuk membuat semua tabel utama dalam sistem sekolah
 * Migration ini membuat tabel: mapel, guru, kelas, siswa, jadwal, nilai, absensi, pengumuman
 * Juga menambahkan kolom role ke tabel users
 */
return new class extends Migration
{
    /**
     * Method up - Menjalankan migration (membuat tabel)
     * Membuat semua tabel yang diperlukan untuk sistem sekolah
     * 
     * @return void
     */
    public function up(): void
    {
        // Tambahkan kolom role ke tabel users jika belum ada
        // Role menentukan level akses user (admin/guru/siswa)
        // Menggunakan try-catch untuk menghindari error jika kolom sudah ada
        try {
            Schema::table('users', function (Blueprint $table) {
                // Cek menggunakan hasColumn dengan cara yang lebih aman
                $columns = DB::select('SHOW COLUMNS FROM users WHERE Field = "role"');
                if (empty($columns)) {
                    // Menambahkan kolom enum untuk role dengan default 'siswa'
                    $table->enum('role', ['admin', 'guru', 'siswa'])->default('siswa')->after('email');
                }
            });
        } catch (\Exception $e) {
            // Kolom mungkin sudah ada, abaikan error
        }

        // Membuat tabel Mapel (Mata Pelajaran) jika belum ada
        // Tabel menyimpan data mata pelajaran yang diajarkan di sekolah
        if (!Schema::hasTable('mapel')) {
            Schema::create('mapel', function (Blueprint $table) {
                $table->id();                      // Primary key auto-increment
                $table->string('kode', 10)->unique(); // Kode mata pelajaran (unik)
                $table->string('nama', 100);         // Nama mata pelajaran
                $table->integer('kkm')->default(75); // Kriteria Ketuntasan Minimal
                $table->timestamps();                // Timestamps (created_at, updated_at)
            });
        }

        // Membuat tabel Guru jika belum ada
        // Tabel menyimpan data guru/tenaga pengajar
        if (!Schema::hasTable('guru')) {
            Schema::create('guru', function (Blueprint $table) {
                $table->id();                      // Primary key
                $table->string('nip', 20)->unique(); // Nomor Induk Pegawai (unik)
                $table->string('nama');              // Nama lengkap guru
                $table->string('alamat')->nullable(); // Alamat guru
                $table->string('no_telp')->nullable(); // Nomor telepon
                $table->date('tgl_lahir')->nullable(); // Tanggal lahir
                $table->enum('jk', ['L', 'P'])->nullable(); // Jenis kelamin
                // Foreign key ke tabel users (akun login guru)
                $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
                // Foreign key ke tabel mapel (mata pelajaran yang diampu)
                $table->foreignId('mapel_id')->nullable()->constrained('mapel')->onDelete('set null');
                $table->timestamps();                // Timestamps
            });
        }

        // Membuat tabel Kelas jika belum ada
        // Tabel menyimpan data kelas di sekolah
        if (!Schema::hasTable('kelas')) {
            Schema::create('kelas', function (Blueprint $table) {
                $table->id();                      // Primary key
                $table->string('nama', 50);         // Nama kelas (VII-A, VIII-B)
                $table->string('tingkat', 10);      // Tingkat kelas (VII, VIII, IX)
                // Foreign key ke tabel guru (walikelas)
                $table->foreignId('walikelas_id')->nullable()->constrained('guru')->onDelete('set null');
                $table->timestamps();                // Timestamps
            });
        }

        // Membuat tabel Siswa jika belum ada
        // Tabel menyimpan data siswa/peserta didik
        if (!Schema::hasTable('siswa')) {
            Schema::create('siswa', function (Blueprint $table) {
                $table->id();                      // Primary key
                $table->string('nis', 20)->unique(); // Nomor Induk Siswa (unik)
                $table->string('nik', 20)->nullable(); // Nomor Induk Kependudukan
                $table->string('nama');              // Nama lengkap siswa
                $table->enum('jk', ['L', 'P'])->nullable(); // Jenis kelamin
                $table->string('tempat_lahir', 100)->nullable(); // Tempat lahir siswa
                $table->date('tgl_lahir')->nullable(); // Tanggal lahir
                $table->string('agama', 20)->nullable(); // Agama siswa
                $table->text('alamat')->nullable(); // Alamat siswa
                $table->string('rt', 10)->nullable(); // RT
                $table->string('rw', 10)->nullable(); // RW
                $table->string('dusun', 100)->nullable(); // Dusun
                $table->string('kecamatan', 100)->nullable(); // Kecamatan
                $table->string('kode_pos', 10)->nullable(); // Kode Pos
                $table->string('jenis_tinggal', 50)->nullable(); // Jenis Tinggal
                $table->string('jalan_transportasi', 100)->nullable(); // Jalan Transportasi
                $table->string('no_telp', 20)->nullable(); // Nomor telepon
                $table->string('shkun', 50)->nullable(); // SKHUN
                $table->enum('penerima_kps', ['Ya', 'Tidak'])->default('Tidak'); // Penerima KPS
                $table->string('no_kps', 50)->nullable(); // No KPS
                // Foreign key ke tabel users (akun login siswa)
                $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
                // Foreign key ke tabel kelas (kelas tempat siswa belajar)
                $table->foreignId('kelas_id')->nullable()->constrained('kelas')->onDelete('set null');
                $table->timestamps();                // Timestamps
            });
        }

        // Membuat tabel Jadwal jika belum ada
        // Tabel menyimpan jadwal pelajaran mingguan
        if (!Schema::hasTable('jadwal')) {
            Schema::create('jadwal', function (Blueprint $table) {
                $table->id();                      // Primary key
                // Foreign key ke tabel kelas
                $table->foreignId('kelas_id')->constrained('kelas')->onDelete('cascade');
                // Foreign key ke tabel mapel
                $table->foreignId('mapel_id')->constrained('mapel')->onDelete('cascade');
                // Foreign key ke tabel guru (yang mengajar)
                $table->foreignId('guru_id')->constrained('guru')->onDelete('cascade');
                // Hari pembelajaran (Senin-Sabtu)
                $table->enum('hari', ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu']);
                $table->time('jam_mulai');         // Jam mulai pelajaran
                $table->time('jam_selesai');       // Jam selesai pelajaran
                $table->timestamps();                // Timestamps
            });
        }

        // Membuat tabel Nilai jika belum ada
        // Tabel menyimpan nilai siswa untuk setiap mata pelajaran
        if (!Schema::hasTable('nilai')) {
            Schema::create('nilai', function (Blueprint $table) {
                $table->id();                      // Primary key
                // Foreign key ke tabel siswa
                $table->foreignId('siswa_id')->constrained('siswa')->onDelete('cascade');
                // Foreign key ke tabel mapel
                $table->foreignId('mapel_id')->constrained('mapel')->onDelete('cascade');
                // Foreign key ke tabel guru (yang memberikan nilai)
                $table->foreignId('guru_id')->constrained('guru')->onDelete('cascade');
                // Foreign key ke tabel jadwal
                $table->foreignId('jadwal_id')->nullable()->constrained('jadwal')->onDelete('set null');
                $table->decimal('nilai', 5, 2);     // Nilai numerik (maks 999.99)
                // Jenis nilai (tugas, UTS, UAS, UH)
                $table->enum('jenis', ['tugas', 'uts', 'uas', 'uh']);
                $table->string('semester', 10);     // Semester (Ganjil/Genap)
                $table->text('keterangan')->nullable(); // Keterangan tambahan
                $table->timestamps();                // Timestamps
            });
        }

        // Membuat tabel Absensi jika belum ada
        // Tabel menyimpan kehadiran siswa
        if (!Schema::hasTable('absensi')) {
            Schema::create('absensi', function (Blueprint $table) {
                $table->id();                      // Primary key
                // Foreign key ke tabel siswa
                $table->foreignId('siswa_id')->constrained('siswa')->onDelete('cascade');
                // Foreign key ke tabel jadwal
                $table->foreignId('jadwal_id')->nullable()->constrained('jadwal')->onDelete('set null');
                $table->date('tanggal');            // Tanggal absensi
                // Status kehadiran (hadir, sakit, izin, alpha)
                $table->enum('status', ['hadir', 'sakit', 'izin', 'alpha']);
                $table->text('keterangan')->nullable(); // Keterangan (misal: surat dokter)
                $table->timestamps();                // Timestamps
            });
        }

        // Membuat tabel Pengumuman jika belum ada
        // Tabel menyimpan pengumuman/berita sekolah
        if (!Schema::hasTable('pengumuman')) {
            Schema::create('pengumuman', function (Blueprint $table) {
                $table->id();                      // Primary key
                $table->string('judul');            // Judul pengumuman
                $table->text('isi');               // Isi/konten pengumuman
                $table->date('tgl_post');           // Tanggal posting
                // Foreign key ke tabel users (penulis)
                $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
                $table->timestamps();                // Timestamps
            });
        }
    }

    /**
     * Method down - Membatalkan migration (menghapus tabel)
     * Menghapus semua tabel yang dibuat dalam method up
     * Urutan penghapusan harus reverse (child table dulu)
     * 
     * @return void
     */
    public function down(): void
    {
        // Hapus tabel pengumuman dulu (child table)
        Schema::dropIfExists('pengumuman');
        // Hapus tabel absensi
        Schema::dropIfExists('absensi');
        // Hapus tabel nilai
        Schema::dropIfExists('nilai');
        // Hapus tabel jadwal
        Schema::dropIfExists('jadwal');
        // Hapus tabel siswa
        Schema::dropIfExists('siswa');
        // Hapus tabel kelas
        Schema::dropIfExists('kelas');
        // Hapus tabel guru
        Schema::dropIfExists('guru');
        // Hapus tabel mapel
        Schema::dropIfExists('mapel');
        // Hapus kolom role dari tabel users
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });
    }
};
