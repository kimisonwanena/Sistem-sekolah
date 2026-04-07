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
 * PpdbRegistration Model - Model untuk tabel pendaftaran PPDB
 * Bertugas mengelola data calon siswa baru dalam sistem sekolah
 * Model ini mencatat seluruh data pendaftar PPDB (Penerimaan Peserta Didik Baru)
 */
class PpdbRegistration extends Model
{
    // Menggunakan trait HasFactory untuk membuat instance model melalui factory
    use HasFactory;

    // Nama tabel database yang digunakan oleh model ini
    protected $table = 'ppdb_registrations';

    // Field yang dapat diisi secara massal (mass assignment)
    protected $fillable = [
        'nama_lengkap',    // Nama lengkap calon siswa
        'nik',            // Nomor Induk Kependudukan
        'tempat_lahir',   // Tempat lahir calon siswa
        'tgl_lahir',      // Tanggal lahir calon siswa
        'jk',             // Jenis kelamin (L/P)
        'alamat',         // Alamat tempat tinggal
        'no_telp',        // Nomor telepon calon siswa
        'email',          // Email calon siswa
        'nama_ortu',      // Nama orang tua/wali
        'no_telp_ortu',   // Nomor telepon orang tua/wali
        'asal_sekolah',   // Asal sekolah sebelumnya
        'status',         // Status pendaftaran (pending/approved/rejected)
        'catatan',        // Catatan dari admin (penerimaan/penolakan)
        'user_id',        // Foreign key ke tabel users (akun siswa jika diterima)
        'siswa_id',       // Foreign key ke tabel siswa (jika diterima)
        'foto',           // Foto calon siswa
        
        // Data Ayah
        'nama_ayah',
        'tahun_lahir_ayah',
        'jenjang_pendidikan_ayah',
        'pekerjaan_ayah',
        'pendapatan_ayah',
        'nik_ayah',
        
        // Data Ibu
        'nama_ibu',
        'tahun_lahir_ibu',
        'jenjang_pendidikan_ibu',
        'pekerjaan_ibu',
        'pendapatan_ibu',
        'nik_ibu',
        // Berkas pendukung (nullable - akan diisi jika upload)
        'ijazah_path',
        'akta_lahir_path',
        'ktp_ortu_path',
        'kk_path',
    ];



    // Konversi tipe data untuk attribute
    protected $casts = [
        'tgl_lahir' => 'date',  // Tanggal lahir dikonversi ke tipe date
    ];

    /**
     * Relasi ke model User
     * Setiap pendaftaran terhubung dengan user (jika sudah disetujui)
     * 
     * @return BelongsTo - Relasi one-to-one inverse
     */
    public function user(): BelongsTo
    {
        // Pendaftaran dimiliki oleh satu User (akun siswa)
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi ke model Siswa
     * Setiap pendaftaran terhubung dengan data siswa (jika sudah disetujui)
     * 
     * @return BelongsTo - Relasi one-to-one inverse
     */
    public function siswa(): BelongsTo
    {
        // Pendaftaran dimiliki oleh satu Siswa (jika diterima)
        return $this->belongsTo(Siswa::class);
    }
}
