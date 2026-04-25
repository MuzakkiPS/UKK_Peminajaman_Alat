<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailAlat extends Model
{
    protected $table = 'detail_alats';

    protected $fillable = [
        'alat_id',
        'kode_unit',
        'kondisi',
        'is_dipinjam',
    ];

    protected $casts = [
        'is_dipinjam' => 'boolean',
    ];

    // ─── Relationships ────────────────────────────────────────────────────────

    public function alat()
    {
        return $this->belongsTo(Alat::class);
    }

    // ─── Scopes ───────────────────────────────────────────────────────────────

   
    public function scopeTersedia($query)
    {
        return $query->where('kondisi', 'baik')->where('is_dipinjam', false);
    }

    
    public function scopeBaik($query)
    {
        return $query->where('kondisi', 'baik');
    }

 
    public function scopeDipinjam($query)
    {
        return $query->where('is_dipinjam', true);
    }

    // ─── Helpers ──────────────────────────────────────────────────────────────

    public static function generateKode(int $alatId, int $nomor): string
    {
        return 'ALT-' . str_pad($alatId, 3, '0', STR_PAD_LEFT)
             . '-U'   . str_pad($nomor,  2, '0', STR_PAD_LEFT);
    }
}