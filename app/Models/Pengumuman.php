<?php
// Mendefinisikan namespace untuk model ini (folder Models)
namespace App\Models;

// Mengimpor trait HasFactory untuk membuat factory model
use Illuminate\Database\Eloquent\Factories\HasFactory;
// Mengimpor base Model dari Laravel
use Illuminate\Database\Eloquent\Model;

/**
 * Pengumuman Model - Model untuk tabel pengumuman sekolah
 * Bertugas mengelola data pengumuman/berita dalam sistem sekolah
 * Pengumuman dapat berstatus draft atau published
 */
class Pengumuman extends Model
{
    // Menggunakan trait HasFactory untuk membuat instance model melalui factory
    use HasFactory;

    // Nama tabel database yang digunakan oleh model ini
    protected $table = 'pengumuman';

    // Field yang dapat diisi secara massal (mass assignment)
    protected $fillable = [
        'judul',        // Judul pengumuman
        'isi',         // Isi/konten pengumuman
        'kategori',    // Kategori pengumuman (berita/pengumuman/sekolah/pendidikan/acara)
        'hari',        // Hari pengumuman (Senin, Selasa, dll)
        'jam',         // Jam pengumuman (08:00, 10:00, dll)
        'tgl_post',    // Tanggal posting pengumuman
        'user_id',     // Foreign key ke tabel users (penulis)
        'author',      // Nama penulis pengumuman
        'status',     // Status pengumuman (published/draft)
        'file_path',   // Lokasi file foto/video
        'tipe_file',   // Tipe file (foto/video)
        'video_url',   // URL video (YouTube/dll)
    ];

    // Konversi tipe data untuk attribute
    protected $casts = [
        'tgl_post' => 'date',  // Tanggal posting dikonversi ke tipe date
        'jam' => 'datetime'  // Jam dikonversi ke format waktu
    ];
}
