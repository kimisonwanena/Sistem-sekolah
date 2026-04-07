<?php
// Mendefinisikan namespace untuk model ini (folder Models)
namespace App\Models;

// Mengimpor trait HasFactory untuk membuat factory model
use Illuminate\Database\Eloquent\Factories\HasFactory;
// Mengimpor base Model dari Laravel
use Illuminate\Database\Eloquent\Model;
// Mengimpor relasi BelongsTo untuk relasi one-to-one/inverse
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Galeri Model - Model untuk tabel galeri foto/video sekolah
 * Bertugas mengelola data galeri dalam sistem sekolah
 * Galeri dapat berupa foto atau video
 */
class Galeri extends Model
{
    // Menggunakan trait HasFactory untuk membuat instance model melalui factory
    use HasFactory;

    // Nama tabel database yang digunakan oleh model ini
    protected $table = 'galeri';

    // Field yang dapat diisi secara massal (mass assignment)
    protected $fillable = [
        'judul',        // Judul galeri
        'deskripsi',    // Deskripsi galeri
        'file_path',    // Lokasi file foto/video di storage
        'tipe',         // Tipe galeri (foto/video)
        'video_url',    // URL video (jika dari YouTube/dll)
        'user_id',     // Foreign key ke tabel users (yang upload)
    ];

    /**
     * Relasi ke model User
     * Setiap galeri diupload oleh satu user (admin/guru)
     * 
     * @return BelongsTo - Relasi one-to-one inverse
     */
    public function user(): BelongsTo
    {
        // Galeri dimiliki oleh satu User (yang upload)
        return $this->belongsTo(User::class);
    }
}
