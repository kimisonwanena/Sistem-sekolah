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
 * Materi Model - Model untuk tabel materi pembelajaran
 * Bertugas mengelola data materi belajar dalam sistem sekolah
 * Materi diupload oleh guru dan terkait dengan mata pelajaran
 */
class Materi extends Model
{
    // Menggunakan trait HasFactory untuk membuat instance model melalui factory
    use HasFactory;

    // Nama tabel database yang digunakan oleh model ini
    protected $table = 'materi';

    // Field yang dapat diisi secara massal (mass assignment)
    protected $fillable = [
        'mapel_id',      // Foreign key ke tabel mata pelajaran
        'user_id',      // Foreign key ke tabel users (guru yang upload)
        'judul',        // Judul materi
        'deskripsi',    // Deskripsi materi
        'file_path',    // Lokasi file materi di storage
        'file_name',   // Nama asli file materi
    ];

    /**
     * Relasi ke model Mapel
     * Setiap materi untuk satu mata pelajaran
     * 
     * @return BelongsTo - Relasi one-to-one inverse
     */
    public function mapel(): BelongsTo
    {
        // Materi dimiliki oleh satu Mata Pelajaran
        return $this->belongsTo(Mapel::class);
    }

    /**
     * Relasi ke model User
     * Setiap materi diupload oleh satu user (guru)
     * 
     * @return BelongsTo - Relasi one-to-one inverse
     */
    public function user(): BelongsTo
    {
        // Materi dimiliki oleh satu User (guru yang upload)
        return $this->belongsTo(User::class);
    }
}
