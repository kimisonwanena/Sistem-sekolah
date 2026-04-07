<?php
// Mendefinisikan namespace untuk model ini (folder Models)
namespace App\Models;

// Mengimpor trait HasFactory untuk membuat factory model
use Illuminate\Database\Eloquent\Factories\HasFactory;
// Mengimpor base Model dari Laravel
use Illuminate\Database\Eloquent\Model;
// Mengimpor relasi BelongsTo untuk relasi one-to-one/inverse
use Illuminate\Database\Eloquent\Relations\BelongsTo;
// Mengimpor relasi HasMany untuk relasi one-to-many
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Jadwal Model - Model untuk tabel jadwal pelajaran
 * Bertugas mengelola data jadwal pembelajaran dalam sistem sekolah
 * Jadwal menghubungkan kelas, mata pelajaran, guru, dan waktu
 */
class Jadwal extends Model
{
    // Menggunakan trait HasFactory untuk membuat instance model melalui factory
    use HasFactory;

    // Nama tabel database yang digunakan oleh model ini
    protected $table = 'jadwal';

    // Field yang dapat diisi secara massal (mass assignment)
    protected $fillable = [
        'kelas_id',      // Foreign key ke tabel kelas
        'mapel_id',     // Foreign key ke tabel mata pelajaran
        'guru_id',      // Foreign key ke tabel guru (yang mengajar)
        'hari',         // Hari pembelajaran (Senin-Sabtu)
        'jam_mulai',    // Jam mulai pelajaran (format: HH:MM)
        'jam_selesai'  // Jam selesai pelajaran (format: HH:MM)
    ];

    /**
     * Relasi ke model Kelas
     * Setiap jadwal milik satu kelas
     * 
     * @return BelongsTo - Relasi one-to-one inverse
     */
    public function kelas(): BelongsTo
    {
        // Jadwal dimiliki oleh satu Kelas
        return $this->belongsTo(Kelas::class);
    }

    /**
     * Relasi ke model Mapel
     * Setiap jadwal untuk satu mata pelajaran
     * 
     * @return BelongsTo - Relasi one-to-one inverse
     */
    public function mapel(): BelongsTo
    {
        // Jadwal dimiliki oleh satu Mata Pelajaran
        return $this->belongsTo(Mapel::class);
    }

    /**
     * Relasi ke model Guru
     * Setiap jadwal diajarkan oleh satu guru
     * 
     * @return BelongsTo - Relasi one-to-one inverse
     */
    public function guru(): BelongsTo
    {
        // Jadwal dimiliki oleh satu Guru (yang mengajar)
        return $this->belongsTo(Guru::class);
    }

    /**
     * Relasi ke model Absensi
     * Setiap jadwal dapat memiliki banyak record absensi
     * 
     * @return HasMany - Relasi one-to-many
     */
    public function absensi(): HasMany
    {
        // Jadwal memiliki banyak Absensi
        return $this->hasMany(Absensi::class);
    }
}
