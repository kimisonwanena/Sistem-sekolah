<?php
// Mendefinisikan namespace untuk model ini (folder Models)
namespace App\Models;

// Mengimpor trait HasFactory untuk membuat factory model
use Illuminate\Database\Eloquent\Factories\HasFactory;
// Mengimpor class Authenticatable sebagai base untuk model user
use Illuminate\Foundation\Auth\User as Authenticatable;
// Mengimpor trait Notifiable untuk notifikasi
use Illuminate\Notifications\Notifiable;
// Mengimpor relasi HasOne untuk relasi one-to-one
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * User Model - Model untuk tabel users (akun pengguna)
 * Bertugas mengelola data user dalam sistem sekolah
 * Extends Authenticatable untuk fitur autentikasi Laravel
 * User dapat berupa admin, guru, atau siswa
 */
class User extends Authenticatable
{
    // Menggunakan trait HasFactory dan Notifiable
    use HasFactory, Notifiable;

    // Field yang dapat diisi secara massal (mass assignment)
    protected $fillable = [
        'name',            // Nama lengkap user
        'email',           // Email user (username untuk login)
        'password',        // Password user (di-hash)
        'role',            // Peran user (admin/guru/siswa)
        'is_approved',     // Status approval user (belum_disetujui/diterima)
        'approved_by',     // ID user yang menyetujui
        'approved_at'      // Tanggal persetujuan
    ];

    // Field yang disembunyikan saat model di-serialize ke array/JSON
    protected $hidden = [
        'password',        // Password disembunyikan untuk keamanan
        'remember_token',  // Token remember me disembunyikan
    ];

    /**
     * Mengkonversi attribute ke tipe data yang sesuai
     * 
     * @return array - Array konversi tipe data
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',  // Tanggal verifikasi email
            'password' => 'hashed',             // Password otomatis di-hash
        ];
    }

    /**
     * Relasi ke model Siswa
     * Satu user dapat memiliki satu data siswa
     * 
     * @return HasOne - Relasi one-to-one
     */
    public function siswa(): HasOne
    {
        // User memiliki satu Siswa
        return $this->hasOne(Siswa::class);
    }

    /**
     * Relasi ke model Guru
     * Satu user dapat memiliki satu data guru
     * 
     * @return HasOne - Relasi one-to-one
     */
    public function guru(): HasOne
    {
        // User memiliki satu Guru
        return $this->hasOne(Guru::class);
    }

    /**
     * Menetapkan peran (role) kepada user
     * 
     * @param string $role - Peran yang akan ditetapkan
     * @return void
     */
    public function assignRole($role)
    {
        // Update role user
        $this->update(['role' => $role]);
    }

    /**
     * Memeriksa apakah user memiliki peran tertentu
     * 
     * @param string $role - Peran yang akan dicek
     * @return bool - True jika user memiliki peran tersebut
     */
    public function hasRole($role)
    {
        // Cek apakah role user sama dengan parameter
        return $this->role === $role;
    }

    /**
     * Memeriksa apakah user sudah disetujui (approved)
     * Guru dan siswa harus disetujui admin sebelum bisa login
     * 
     * @return bool - True jika user sudah disetujui
     */
    public function isApproved()
    {
        // Cek status approval user
        return $this->is_approved === true;
    }

    /**
     * Relasi ke model User (approver)
     * Mengambil data user yang menyetujui user ini
     * 
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo - Relasi BelongsTo
     */
    public function approver()
    {
        // User disetujui oleh User lain (admin)
        return $this->belongsTo(User::class, 'approved_by');
    }

    /**
     * MenyetujuI user (approve)
     * Dipanggil oleh admin untuk menyetujui user (guru/siswa)
     * 
     * @param User $approver - User yang menyetujui (biasanya admin)
     * @return void
     */
    public function approve(User $approver)
    {
        // Update status approval
        $this->update([
            'is_approved' => true,       // Set status menjadi disetujui
            'approved_by' => $approver->id,  // ID yang menyetujui
            'approved_at' => now(),      // Tanggal persetujuan
        ]);
    }
}
