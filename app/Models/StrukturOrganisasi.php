<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StrukturOrganisasi extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'struktur_organisasi';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'nama',
        'jabatan',
        'nip',
        'foto',
        'deskripsi',
        'urutan',
        'kategori',
        'status',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'status' => 'boolean',
    ];

    /**
     * Scope a query to only include active struktur organisasi.
     */
    public function scopeActive($query)
    {
        return $query->where('status', true)->orderBy('urutan');
    }

    /**
     * Scope a query to order by kategori.
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('kategori')->orderBy('urutan');
    }
}

