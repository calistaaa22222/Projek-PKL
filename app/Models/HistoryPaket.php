<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\User;

class HistoryPaket extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_karyawan',
        'kode_unik_paket',
        'nohp',
        'foto',
        'status_paket',
        'confirmed_by',
    ];

    /**
     * Relasi ke user yang mengkonfirmasi paket.
     */
    public function confirmedByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'confirmed_by');
    }

    // HAPUS relasi yang tidak sesuai
    // public function karyawan() {
    //     return $this->belongsTo(User::class, 'nama_karyawan');
    // }
}
