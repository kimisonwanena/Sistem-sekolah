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
 * AbsensiGuru Model - Model untuk tabel absensi_guru
 * Bertugas mengelola data kehadiran guru dalam sistem sekolah
 * Absensi guru mencatat kehadiran guru berdasarkan tanggal dan status
 */
class AbsensiGuru extends Model
{
    // Menggunakan trait HasFactory untuk membuat instance model melalui factory
    use HasFactory;

    // Nama tabel database yang digunakan oleh model ini
    protected $table = 'absensi_guru';

    // Field yang dapat diisi secara massal (mass assignment)
    protected $fillable = [
        'guru_id',      // Foreign key ke tabel guru
        'tanggal',      // Tanggal absensi
        'hari',         // Hari absensi (Senin-Sabtu)
        'status',       // Status kehadiran (Hadir, Izin, Sakit, Alpha)
        'keterangan'    // Keterangan tambahan (jika ada)
    ];

    // Konversi tipe data untuk attribute
    protected $casts = [
        'tanggal' => 'date'  // Tanggal dikonversi ke tipe date
    ];

    /**
     * Relasi ke model Guru
     * Setiap absensi dimiliki oleh satu guru
     * 
     * @return BelongsTo - Relasi one-to-one inverse
     */
    public function guru(): BelongsTo
    {
        // AbsensiGuru dimiliki oleh satu Guru
        // Menggunakan explicit foreign key untuk menghindari masalah
        return $this->belongsTo(Guru::class, 'guru_id', 'id');
    }
}

