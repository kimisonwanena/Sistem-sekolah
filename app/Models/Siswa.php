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
 * Siswa Model - Model untuk tabel data siswa
 * Bertugas mengelola data siswa dalam sistem sekolah
 * Siswa adalah peserta didik yang terdaftar di sekolah
 */
class Siswa extends Model
{
    // Menggunakan trait HasFactory untuk membuat instance model melalui factory
    use HasFactory;

    // Nama tabel database yang digunakan oleh model ini
    protected $table = 'siswa';

    // Field yang dapat diisi secara massal (mass assignment)
    protected $fillable = [
        'nis',             // Nomor Induk Siswa - Identitas unik siswa
        'nik',             // Nomor Induk Kependudukan (Kartu Keluarga)
        'nama',            // Nama lengkap siswa
        'jk',              // Jenis kelamin (L/P)
        'tempat_lahir',    // Tempat lahir siswa
        'tgl_lahir',       // Tanggal lahir siswa
        'alamat',          // Alamat tempat tinggal siswa
        'rt',              // Rukun Tetangga
        'rw',              // Rukun Wilayah
        'dusun',           // Nama dusun/kelurahan
        'kecamatan',       // Nama kecamatan
        'kode_pos',        // Kode pos alamat siswa
        'jenis_tinggal',   // Jenis tinggal (Bersama Orang Tua, Wali, Kost, dll)
        'jalan_transportasi', // Jalan/transportasi yang digunakan
        'no_telp',         // Nomor telepon siswa
        'foto',            // Foto siswa
        'agama',           // Agama siswa
        'shkun',           // Surat Keterangan Hasil UN
        'penerima_kps',    // Status penerima KPS (Ya/Tidak)
        'no_kps',          // Nomor Kartu Program Keluarga Sejahtera
        'user_id',         // Foreign key ke tabel users (akun login)
        'kelas_id',        // Foreign key ke tabel kelas (kelas tempat siswa belajar)
        
        // Data Ayah
        'nama_ayah',               // Nama lengkap ayah
        'tahun_lahir_ayah',        // Tahun lahir ayah
        'jenjang_pendidikan_ayah', // Jenjang pendidikan ayah
        'pekerjaan_ayah',          // Pekerjaan ayah
        'pendapatan_ayah',         // Pendapatan ayah
        'nik_ayah',                // NIK ayah
        
        // Data Ibu
        'nama_ibu',                // Nama lengkap ibu
        'tahun_lahir_ibu',         // Tahun lahir ibu
        'jenjang_pendidikan_ibu',  // Jenjang pendidikan ibu
        'pekerjaan_ibu',           // Pekerjaan ibu
        'pendapatan_ibu',         // Pendapatan ibu
        'nik_ibu'                  // NIK ibu
    ];

    /**
     * Relasi ke model User
     * Setiap siswa memiliki satu akun user untuk login
     * 
     * @return BelongsTo - Relasi one-to-one inverse
     */
    public function user(): BelongsTo
    {
        // Siswa dimiliki oleh satu User
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi ke model Kelas
     * Setiap siswa belajar di satu kelas
     * 
     * @return BelongsTo - Relasi one-to-one inverse
     */
    public function kelas(): BelongsTo
    {
        // Siswa dimiliki oleh satu Kelas
        return $this->belongsTo(Kelas::class);
    }

    /**
     * Relasi ke model Nilai
     * Siswa dapat memiliki banyak nilai dari berbagai mata pelajaran
     * 
     * @return HasMany - Relasi one-to-many
     */
    public function nilai(): HasMany
    {
        // Siswa memiliki banyak Nilai
        return $this->hasMany(Nilai::class);
    }

    /**
     * Relasi ke model Absensi
     * Siswa memiliki banyak record absensi
     * 
     * @return HasMany - Relasi one-to-many
     */
    public function absensi(): HasMany
    {
        // Siswa memiliki banyak Absensi
        return $this->hasMany(Absensi::class);
    }
}
