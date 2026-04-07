-- ============================================================
-- FIX: Berita Tidak Tampil di Website
-- Silakan jalankan query ini di phpMyAdmin
-- ============================================================

-- 1. CEK STRUKTUR TABEL PENGUMUMAN
-- Jika kolom status belum ada, tambahkan dengan query ini:
ALTER TABLE pengumuman ADD COLUMN IF NOT EXISTS status ENUM('published', 'draft') DEFAULT 'published' AFTER isi;

-- 2. UPDATE SEMUA DATA JADI PUBLISHED (JIKA TIDAK ADA YANG TAMPIL)
UPDATE pengumuman SET status = 'published' WHERE status = 'draft' OR status IS NULL;

-- 3. CEK DATA PENGUMUMAN
SELECT id, judul, status, tgl_post FROM pengumuman ORDER BY tgl_post DESC;

-- 4. JIKA INGIN MENAMBAHKAN DATA CONTOH (OPSIONAL)
-- INSERT INTO pengumuman (judul, isi, kategori, tgl_post, status, author, user_id, created_at, updated_at) 
-- VALUES ('Contoh Berita', 'Ini adalah isi berita contoh', 'berita', CURDATE(), 'published', 'Admin', 1, NOW(), NOW());
