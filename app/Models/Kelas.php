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
 * Kelas Model - Model untuk tabel kelas
 * Bertugas mengelola data kelas dalam sistem sekolah
 * Setiap kelas memiliki walikelas dan banyak siswa
 */
class Kelas extends Model
{
    // Menggunakan trait HasFactory untuk membuat instance model melalui factory
    use HasFactory;

    // Nama tabel database yang digunakan oleh model ini
    protected $table = 'kelas';

    // Field yang dapat diisi secara massal (mass assignment)
    protected $fillable = [
        'nama',              // Nama kelas (misal: VII-A, VIII-B)
        'tingkat',           // Tingkat kelas (VII, VIII, IX)
        'kategori',         // Kategori kelas (Regular, Akselerasi, dll)
        'walikelas_id'      // Foreign key ke tabel guru (walikelas)
    ];

    /**
     * Relasi ke model Guru (walikelas)
     * Setiap kelas memiliki satu walikelas (guru kelas)
     * 
     * @return BelongsTo - Relasi one-to-one inverse
     */
    public function walikelas(): BelongsTo
    {
        // Kelas dimiliki oleh satu Guru (sebagai walikelas)
        return $this->belongsTo(Guru::class, 'walikelas_id');
    }

    /**
     * Relasi ke model Siswa
     * Setiap kelas memiliki banyak siswa
     * 
     * @return HasMany - Relasi one-to-many
     */
    public function siswa(): HasMany
    {
        // Kelas memiliki banyak Siswa
        return $this->hasMany(Siswa::class);
    }

    /**
     * Relasi ke model Jadwal
     * Setiap kelas memiliki banyak jadwal pelajaran
     * 
     * @return HasMany - Relasi one-to-many
     */
    public function jadwal(): HasMany
    {
        // Kelas memiliki banyak Jadwal
        return $this->hasMany(Jadwal::class);
    }
}
