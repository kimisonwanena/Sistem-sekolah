<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mpk extends Model
{
    use HasFactory;

    //  nama tabel secara eksplisit untuk menghindari singularisasi otomatis
    protected $table = 'mpk';

    // Nonaktifkan timestamps jika tabel tidak memiliki kolom created_at dan updated_at
    public $timestamps = false;

    protected $fillable = [
        'nama',
        'jabatan',
        'kelas',
        'foto',
        'status',
        'periode',
        'deskripsi',
        'urutan',
    ];

    /**
     * Scope untuk mengambil data MPK aktif
     */
    public function scopeAktif($query)
    {
        return $query->where('status', 'aktif')->orderBy('urutan');
    }
}
