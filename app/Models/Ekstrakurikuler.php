<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Ekstrakurikuler extends Model
{
    use HasFactory;

    protected $table = 'ekstrakurikuler';

    protected $fillable = [
        'nama_ekstrakurikuler',
        'kategori',
        'deskripsi',
        'pembimbing_id',
        'hari',
        'jam_mulai',
        'jam_selesai',
        'tempat',
        'gambar',
        'link_pendaftaran',
        'status',
        'user_id',
    ];

    protected $casts = [
        'status' => 'boolean',
        'jam_mulai' => 'datetime:H:i',
        'jam_selesai' => 'datetime:H:i',
    ];

    public function pembimbing(): BelongsTo
    {
        return $this->belongsTo(Guru::class, 'pembimbing_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getKategoriLabelAttribute(): string
    {
        return match($this->kategori) {
            'olahraga' => 'Olahraga',
            'seni_musik' => 'Seni Musik',
            'seni_rupa' => 'Seni Rupa',
            default => $this->kategori,
        };
    }

    public function getJamAttribute(): string
    {
        if ($this->jam_mulai && $this->jam_selesai) {
            return $this->jam_mulai->format('H:i') . ' - ' . $this->jam_selesai->format('H:i');
        }
        return '-';
    }
}
