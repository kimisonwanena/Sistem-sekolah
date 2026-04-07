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
 * Nilai Model - Model untuk tabel nilai siswa
 * Bertugas mengelola data nilai dalam sistem sekolah
 * Nilai menghubungkan siswa dengan mata pelajaran yang diambil
 */
class Nilai extends Model
{
    // Menggunakan trait HasFactory untuk membuat instance model melalui factory
    use HasFactory;

    // Nama tabel database yang digunakan oleh model ini
    protected $table = 'nilai';

    // Field yang dapat diisi secara massal (mass assignment)
    protected $fillable = [
        'siswa_id',      // Foreign key ke tabel siswa
        'mapel_id',     // Foreign key ke tabel mata pelajaran
        'guru_id',      // Foreign key ke tabel guru (yang memberikan nilai)
        'jadwal_id',    // Foreign key ke tabel jadwal
        'nilai',        // Nilai numerik (0-100)
        'grade',        // Grade (A, B, C, D, E) - akan dihitung otomatis
        'jenis',        // Jenis nilai (Tugas, UTS, UAS, dll)
        'semester',     // Semester (Ganjil/Genap)
        'keterangan'   // Keterangan tambahan
    ];

    // Konversi tipe data untuk attribute
    protected $casts = [
        'nilai' => 'decimal:2'  // Nilai disimpan sebagai desimal dengan 2 angka di belakang koma
    ];

    /**
     * Accessor: Mendapatkan grade otomatis berdasarkan nilai
     * A = 80-100
     * B = 70-79
     * C = 60-69
     * D = 30-59
     * E = 0-29
     * 
     * @return string - Grade (A, B, C, D, atau E)
     */
    public function getGradeAttribute(): string
    {
        $nilai = $this->nilai;
        
        if ($nilai >= 80) {
            return 'A';
        } elseif ($nilai >= 70) {
            return 'B';
        } elseif ($nilai >= 60) {
            return 'C';
        } elseif ($nilai >= 30) {
            return 'D';
        } else {
            return 'E';
        }
    }

    /**
     * Relasi ke model Siswa
     * Setiap nilai milik satu siswa
     * 
     * @return BelongsTo - Relasi one-to-one inverse
     */
    public function siswa(): BelongsTo
    {
        // Nilai dimiliki oleh satu Siswa
        return $this->belongsTo(Siswa::class);
    }

    /**
     * Relasi ke model Mapel
     * Setiap nilai untuk satu mata pelajaran
     * 
     * @return BelongsTo - Relasi one-to-one inverse
     */
    public function mapel(): BelongsTo
    {
        // Nilai dimiliki oleh satu Mata Pelajaran
        return $this->belongsTo(Mapel::class);
    }

    /**
     * Relasi ke model Guru
     * Setiap nilai diberikan oleh satu guru
     * 
     * @return BelongsTo - Relasi one-to-one inverse
     */
    public function guru(): BelongsTo
    {
        // Nilai dimiliki oleh satu Guru (yang memberikan nilai)
        return $this->belongsTo(Guru::class);
    }

    /**
     * Relasi ke model Jadwal
     * Setiap nilai terkait dengan satu jadwal pelajaran
     * 
     * @return BelongsTo - Relasi one-to-one inverse
     */
    public function jadwal(): BelongsTo
    {
        // Nilai dimiliki oleh satu Jadwal
        return $this->belongsTo(Jadwal::class);
    }
}
