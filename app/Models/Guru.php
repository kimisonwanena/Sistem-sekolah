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
 * Guru Model - Model untuk tabel data guru
 * Bertugas mengelola data guru dalam sistem sekolah
 * Guru dapat mengajar mata pelajaran dan menjadi walikelas
 */
class Guru extends Model
{
    // Menggunakan trait HasFactory untuk membuat instance model melalui factory
    use HasFactory;

    // Nama tabel database yang digunakan oleh model ini
    protected $table = 'guru';

    // Field yang dapat diisi secara massal (mass assignment)
    protected $fillable = [
        'nip',                    // Nomor Induk Pegawai - Identitas unik guru
        'nama',                   // Nama lengkap guru
        'tempat_lahir',           // Tempat lahir guru
        'tgl_lahir',              // Tanggal lahir guru
        'jk',                    // Jenis kelamin (L/P)
        'alamat',                 // Alamat tempat tinggal guru
        'no_telp',                // Nomor telepon guru
        'status_pegawai',        // Status Pegawai (Tetap, Kontrak, Honorer, dll)
        'pangkat_golang',        // Pangkat/Golongan Ruang (contoh: III/a, IV/b)
        'no_sk_cpns',            // No SK Cpns
        'no_sk_kontrak',         // No SK Kontrak
        'no_sk_honor',           // No SK Honor Pertama
        'no_sk_terait',          // No SK Teraikir (Tugas Akhir)
        'pendidikan_terakhir',   // Pendidikan terakhir (S1, S2, S3, D4, dll)
        'foto',                  // Foto guru
        'user_id',               // Foreign key ke tabel users (akun login)
        'mapel_id'               // Foreign key ke tabel mapel (mata pelajaran yang diampu)
    ];

    /**
     * Relasi ke model User
     * Setiap guru memiliki satu akun user untuk login
     * 
     * @return BelongsTo - Relasi one-to-one inverse
     */
    public function user(): BelongsTo
    {
        // Guru dimiliki oleh satu User
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi ke model Mapel
     * Setiap guru mengampu satu mata pelajaran
     * 
     * @return BelongsTo - Relasi one-to-one inverse
     */
    public function mapel(): BelongsTo
    {
        // Guru dimiliki oleh satu Mata Pelajaran
        return $this->belongsTo(Mapel::class);
    }

    /**
     * Relasi ke model Kelas
     * Seorang guru dapat menjadi walikelas untuk beberapa kelas
     * 
     * @return HasMany - Relasi one-to-many
     */
    public function kelas(): HasMany
    {
        // Guru memiliki banyak Kelas (sebagai walikelas)
        return $this->hasMany(Kelas::class, 'walikelas_id');
    }

    /**
     * Relasi ke model Jadwal
     * Guru memiliki banyak jadwal mengajar
     * 
     * @return HasMany - Relasi one-to-many
     */
    public function jadwal(): HasMany
    {
        // Guru memiliki banyak Jadwal
        return $this->hasMany(Jadwal::class);
    }

    /**
     * Relasi ke model Nilai
     * Guru dapat memasukkan nilai untuk banyak siswa
     * 
     * @return HasMany - Relasi one-to-many
     */
    public function nilai(): HasMany
    {
        // Guru memiliki banyak Nilai
        return $this->hasMany(Nilai::class);
    }
}
