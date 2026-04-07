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
 * Absensi Model - Model untuk tabel absensi siswa
 * Bertugas mengelola data kehadiran siswa dalam sistem sekolah
 * Absensi mencatat kehadiran siswa pada setiap jadwal pelajaran
 */
class Absensi extends Model
{
    // Menggunakan trait HasFactory untuk membuat instance model melalui factory
    use HasFactory;

    // Nama tabel database yang digunakan oleh model ini
    protected $table = 'absensi';

    // Field yang dapat diisi secara massal (mass assignment)
    protected $fillable = [
        'siswa_id',      // Foreign key ke tabel siswa
        'jadwal_id',    // Foreign key ke tabel jadwal
        'tanggal',      // Tanggal absensi
        'hari',         // Hari absensi (Senin-Sabtu)
        'status',       // Status kehadiran (Hadir, Izin, Sakit, Alpha)
        'keterangan'   // Keterangan tambahan (jika ada)
    ];

    // Konversi tipe data untuk attribute
    protected $casts = [
        'tanggal' => 'date'  // Tanggal dikonversi ke tipe date
    ];

    /**
     * Relasi ke model Siswa
     * Setiap absensi milik satu siswa
     * 
     * @return BelongsTo - Relasi one-to-one inverse
     */
    public function siswa(): BelongsTo
    {
        // Absensi dimiliki oleh satu Siswa
        return $this->belongsTo(Siswa::class);
    }

    /**
     * Relasi ke model Jadwal
     * Setiap absensi terkait dengan satu jadwal pelajaran
     * 
     * @return BelongsTo - Relasi one-to-one inverse
     */
    public function jadwal(): BelongsTo
    {
        // Absensi dimiliki oleh satu Jadwal
        return $this->belongsTo(Jadwal::class);
    }
}
