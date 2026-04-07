<?php
// Mendefinisikan namespace untuk model ini (folder Models)
namespace App\Models;

// Mengimpor trait HasFactory untuk membuat factory model
use Illuminate\Database\Eloquent\Factories\HasFactory;
// Mengimpor base Model dari Laravel
use Illuminate\Database\Eloquent\Model;
// Mengimpor relasi HasMany untuk relasi one-to-many
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Mapel Model - Model untuk tabel mata pelajaran
 * Bertugas mengelola data mata pelajaran dalam sistem sekolah
 * Setiap mata pelajaran diampu oleh guru dan memiliki jadwal
 */
class Mapel extends Model
{
    // Menggunakan trait HasFactory untuk membuat instance model melalui factory
    use HasFactory;

    // Nama tabel database yang digunakan oleh model ini
    protected $table = 'mapel';

    // Field yang dapat diisi secara massal (mass assignment)
    protected $fillable = [
        'kode',      // Kode mata pelajaran (misal: MTK, B.ING)
        'nama',      // Nama mata pelajaran (Matematika, Bahasa Inggris)
        'kkm',       // Kriteria Ketuntasan Minimal (nilai minimum kelulusan)
        'kategori'  // Kategori mata pelajaran (Umum, Ips, Ipa, dll)
    ];

    /**
     * Relasi ke model Guru
     * Setiap mata pelajaran dapat diampu oleh banyak guru
     * 
     * @return HasMany - Relasi one-to-many
     */
    public function guru(): HasMany
    {
        // Mapel memiliki banyak Guru (yang mengampu)
        return $this->hasMany(Guru::class);
    }

    /**
     * Relasi ke model Jadwal
     * Setiap mata pelajaran memiliki banyak jadwal pelajaran
     * 
     * @return HasMany - Relasi one-to-many
     */
    public function jadwal(): HasMany
    {
        // Mapel memiliki banyak Jadwal
        return $this->hasMany(Jadwal::class);
    }

    /**
     * Relasi ke model Nilai
     * Setiap mata pelajaran memiliki banyak nilai siswa
     * 
     * @return HasMany - Relasi one-to-many
     */
    public function nilai(): HasMany
    {
        // Mapel memiliki banyak Nilai
        return $this->hasMany(Nilai::class);
    }
}
