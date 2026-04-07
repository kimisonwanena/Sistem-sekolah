-- ============================================================
-- DATABASE: sistem_informasi_sekolah
-- Description: Sistem Informasi Sekolah - Database untuk mengelola data sekolah
-- ============================================================

-- Membuat database jika belum ada
CREATE DATABASE IF NOT EXISTS sistem_informasi_sekolah;
USE sistem_informasi_sekolah;

-- ============================================================
-- TABLE: users (Tabel pengguna/akun login)
-- ============================================================
CREATE TABLE IF NOT EXISTS users (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    email_verified_at TIMESTAMP NULL,
    password VARCHAR(255) NOT NULL,
    remember_token VARCHAR(100) NULL,
    role ENUM('admin', 'guru', 'siswa') DEFAULT 'siswa',
    is_approved TINYINT(1) DEFAULT 0,
    approved_by BIGINT UNSIGNED NULL,
    approved_at TIMESTAMP NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    
    FOREIGN KEY (approved_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: mapel (Tabel Mata Pelajaran)
-- ============================================================
CREATE TABLE IF NOT EXISTS mapel (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    kode VARCHAR(10) UNIQUE NOT NULL,
    nama VARCHAR(100) NOT NULL,
    kkm INT DEFAULT 75,
    kategori VARCHAR(50) NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: guru (Tabel Guru)
-- ============================================================
CREATE TABLE IF NOT EXISTS guru (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nip VARCHAR(20) UNIQUE NOT NULL,
    nama VARCHAR(255) NOT NULL,
    alamat TEXT NULL,
    no_telp VARCHAR(20) NULL,
    tgl_lahir DATE NULL,
    jk ENUM('L', 'P') NULL,
    user_id BIGINT UNSIGNED NOT NULL,
    mapel_id BIGINT UNSIGNED NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (mapel_id) REFERENCES mapel(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: kelas (Tabel Kelas)
-- ============================================================
CREATE TABLE IF NOT EXISTS kelas (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(50) NOT NULL,
    tingkat VARCHAR(10) NOT NULL,
    kategori VARCHAR(50) NULL,
    walikelas_id BIGINT UNSIGNED NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    
    FOREIGN KEY (walikelas_id) REFERENCES guru(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: siswa (Tabel Siswa)
-- ============================================================
CREATE TABLE IF NOT EXISTS siswa (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nis VARCHAR(20) UNIQUE NOT NULL,
    nik VARCHAR(20) NULL,
    nama VARCHAR(255) NOT NULL,
    jk ENUM('L', 'P') NULL,
    tempat_lahir VARCHAR(100) NULL,
    tgl_lahir DATE NULL,
    agama VARCHAR(20) NULL,
    alamat TEXT NULL,
    rt VARCHAR(10) NULL,
    rw VARCHAR(10) NULL,
    dusun VARCHAR(100) NULL,
    kecamatan VARCHAR(100) NULL,
    kode_pos VARCHAR(10) NULL,
    jenis_tinggal VARCHAR(50) NULL,
    jalan_transportasi VARCHAR(100) NULL,
    no_telp VARCHAR(20) NULL,
    shkun VARCHAR(50) NULL,
    penerima_kps ENUM('Ya', 'Tidak') DEFAULT 'Tidak',
    no_kps VARCHAR(50) NULL,
    user_id BIGINT UNSIGNED NOT NULL,
    kelas_id BIGINT UNSIGNED NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (kelas_id) REFERENCES kelas(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: jadwal (Tabel Jadwal Pelajaran)
-- ============================================================
CREATE TABLE IF NOT EXISTS jadwal (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    kelas_id BIGINT UNSIGNED NOT NULL,
    mapel_id BIGINT UNSIGNED NOT NULL,
    guru_id BIGINT UNSIGNED NOT NULL,
    hari ENUM('Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu') NOT NULL,
    jam_mulai TIME NOT NULL,
    jam_selesai TIME NOT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    
    FOREIGN KEY (kelas_id) REFERENCES kelas(id) ON DELETE CASCADE,
    FOREIGN KEY (mapel_id) REFERENCES mapel(id) ON DELETE CASCADE,
    FOREIGN KEY (guru_id) REFERENCES guru(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: nilai (Tabel Nilai Siswa)
-- ============================================================
CREATE TABLE IF NOT EXISTS nilai (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    siswa_id BIGINT UNSIGNED NOT NULL,
    mapel_id BIGINT UNSIGNED NOT NULL,
    guru_id BIGINT UNSIGNED NOT NULL,
    jadwal_id BIGINT UNSIGNED NULL,
    nilai DECIMAL(5,2) NOT NULL,
    jenis ENUM('tugas', 'uts', 'uas', 'uh') NOT NULL,
    semester VARCHAR(10) NOT NULL,
    keterangan TEXT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    
    FOREIGN KEY (siswa_id) REFERENCES siswa(id) ON DELETE CASCADE,
    FOREIGN KEY (mapel_id) REFERENCES mapel(id) ON DELETE CASCADE,
    FOREIGN KEY (guru_id) REFERENCES guru(id) ON DELETE CASCADE,
    FOREIGN KEY (jadwal_id) REFERENCES jadwal(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: absensi (Tabel Absensi Siswa)
-- ============================================================
CREATE TABLE IF NOT EXISTS absensi (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    siswa_id BIGINT UNSIGNED NOT NULL,
    jadwal_id BIGINT UNSIGNED NULL,
    tanggal DATE NOT NULL,
    hari VARCHAR(20) NULL,
    status ENUM('hadir', 'sakit', 'izin', 'alpha') NOT NULL,
    keterangan TEXT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    
    FOREIGN KEY (siswa_id) REFERENCES siswa(id) ON DELETE CASCADE,
    FOREIGN KEY (jadwal_id) REFERENCES jadwal(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: pengumuman (Tabel Pengumuman Sekolah)
-- ============================================================
CREATE TABLE IF NOT EXISTS pengumuman (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(255) NOT NULL,
    isi TEXT NOT NULL,
    tgl_post DATE NOT NULL,
    user_id BIGINT UNSIGNED NOT NULL,
    author VARCHAR(255) NULL,
    status ENUM('published', 'draft') DEFAULT 'draft',
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- HUBUNGAN ANTAR TABLE (RELASI)
-- ============================================================

-- 1. USERS <-> SISWA (One to One)
-- Setiap user (role siswa) memiliki satu data siswa
-- users.id -> siswa.user_id

-- 2. USERS <-> GURU (One to One)
-- Setiap user (role guru) memiliki satu data guru
-- users.id -> guru.user_id

-- 3. USERS <-> PENGUMUMAN (One to Many)
-- Setiap user dapat membuat banyak pengumuman
-- users.id -> pengumuman.user_id

-- 4. MAPEL <-> GURU (One to Many)
-- Setiap mata pelajaran dapat diampu oleh banyak guru
-- mapel.id -> guru.mapel_id. GURU <-> KEL

-- 5AS (One to Many)
-- Setiap guru dapat menjadi walikelas untuk beberapa kelas
-- guru.id -> kelas.walikelas_id

-- 6. KELAS <-> SISWA (One to Many)
-- Setiap kelas memiliki banyak siswa
-- kelas.id -> siswa.kelas_id

-- 7. KELAS <-> JADWAL (One to Many)
-- Setiap kelas memiliki banyak jadwal pelajaran
-- kelas.id -> jadwal.kelas_id

-- 8. MAPEL <-> JADWAL (One to Many)
-- Setiap mata pelajaran memiliki banyak jadwal
-- mapel.id -> jadwal.mapel_id

-- 9. GURU <-> JADWAL (One to Many)
-- Setiap guru memiliki banyak jadwal mengajar
-- guru.id -> jadwal.guru_id

-- 10. SISWA <-> NILAI (One to Many)
-- Setiap siswa memiliki banyak nilai
-- siswa.id -> nilai.siswa_id

-- 11. MAPEL <-> NILAI (One to Many)
-- Setiap mata pelajaran memiliki banyak nilai
-- mapel.id -> nilai.mapel_id

-- 12. GURU <-> NILAI (One to Many)
-- Setiap guru dapat memberikan banyak nilai
-- guru.id -> nilai.guru_id

-- 13. JADWAL <-> NILAI (One to Many)
-- Setiap jadwal dapat memiliki banyak nilai
-- jadwal.id -> nilai.jadwal_id

-- 14. SISWA <-> ABSENSI (One to Many)
-- Setiap siswa memiliki banyak record absensi
-- siswa.id -> absensi.siswa_id

-- 15. JADWAL <-> ABSENSI (One to Many)
-- Setiap jadwal dapat memiliki banyak absensi
-- jadwal.id -> absensi.jadwal_id

-- ============================================================
-- CONTOH QUERY JOIN (Mengambil data dengan relasi)
-- ============================================================

-- Contoh 1: Menampilkan semua siswa beserta nama kelas dan walikelas
-- SELECT 
--     s.nis,
--     s.nama AS nama_siswa,
--     k.nama AS nama_kelas,
--     k.tingkat,
--     g.nama AS nama_walikelas
-- FROM siswa s
-- LEFT JOIN kelas k ON s.kelas_id = k.id
-- LEFT JOIN guru g ON k.walikelas_id = g.id;

-- Contoh 2: Menampilkan jadwal pelajaran untuk kelas tertentu
-- SELECT 
--     j.hari,
--     j.jam_mulai,
--     j.jam_selesai,
--     m.nama AS mata_pelajaran,
--     g.nama AS nama_guru
-- FROM jadwal j
-- JOIN mapel m ON j.mapel_id = m.id
-- JOIN guru g ON j.guru_id = g.id
-- WHERE j.kelas_id = 1
-- ORDER BY j.hari, j.jam_mulai;

-- Contoh 3: Menampilkan nilai siswa untuk mata pelajaran tertentu
-- SELECT 
--     s.nama AS nama_siswa,
--     m.nama AS mata_pelajaran,
--     n.nilai,
--     n.jenis,
--     n.semester,
--     g.nama AS nama_guru
-- FROM nilai n
-- JOIN siswa s ON n.siswa_id = s.id
-- JOIN mapel m ON n.mapel_id = m.id
-- JOIN guru g ON n.guru_id = g.id
-- WHERE n.mapel_id = 1
-- ORDER BY s.nama, n.semester;

-- Contoh 4: Menampilkan rekap absensi siswa
-- SELECT 
--     s.nama AS nama_siswa,
--     COUNT(CASE WHEN a.status = 'hadir' THEN 1 END) AS hadir,
--     COUNT(CASE WHEN a.status = 'sakit' THEN 1 END) AS sakit,
--     COUNT(CASE WHEN a.status = 'izin' THEN 1 END) AS izin,
--     COUNT(CASE WHEN a.status = 'alpha' THEN 1 END) AS alpha,
--     COUNT(*) AS total
-- FROM absensi a
-- JOIN siswa s ON a.siswa_id = s.id
-- GROUP BY s.id, s.nama;

-- Contoh 5: Menampilkan pengumuman terbaru
-- SELECT 
--     p.judul,
--     p.isi,
--     p.tgl_post,
--     p.status,
--     u.name AS penulis
-- FROM pengumuman p
-- JOIN users u ON p.user_id = u.id
-- WHERE p.status = 'published'
-- ORDER BY p.tgl_post DESC;
