<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Alat extends Model
{
    protected $table = 'alats';

    protected $fillable = [
        'nama_alat',
        'kategori_id',
        'stok',
        'harga',
        'foto',
    ];

    // ─── Relationships ────────────────────────────────────────────────────────

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }

    public function detailPeminjaman()
    {
        return $this->hasMany(DetailPeminjaman::class);
    }

    public function detailAlat()
    {
        return $this->hasMany(DetailAlat::class);
    }

    // ─── Helpers ──────────────────────────────────────────────────────────────


    public function syncStok(): void
    {
        $this->update([
            'stok' => $this->detailAlat()
                           ->where('kondisi', 'baik')
                           ->where('is_dipinjam', false)
                           ->count(),
        ]);
    }
}