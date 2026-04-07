<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Osis extends Model
{
    use HasFactory;

    // Men指定 nama tabel secara eksplisit untuk menghindari singularisasi otomatis
    protected $table = 'osis';

    // Nonaktifkan timestamps jika tabel tidak memiliki kolom created_at dan updated_at
    public $timestamps = false;

    protected $fillable = [
        'nama',
        'jabatan',
        'kategori',
        'nama_jabatan',
        'foto',
        'kelas',
        'status',
        'periode',
        'deskripsi',
        'urutan',
    ];

    /**
     * Scope untuk mengambil data OSIS aktif
     */
    public function scopeAktif($query)
    {
        return $query->where('status', 'aktif')->orderBy('urutan');
    }

    /**
     * Scope untuk mengambil pengurus inti
     */
    public function scopePengurusInti($query)
    {
        return $query->where('kategori', 'pengurus')->where('status', 'aktif')->orderBy('urutan');
    }

    /**
     * Scope untuk mengambil seksi
     */
    public function scopeSeksi($query)
    {
        return $query->where('kategori', 'seksi')->where('status', 'aktif')->orderBy('urutan');
    }
}
