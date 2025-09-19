<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class Paket extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_karyawan',
        'nohp',
        'foto',
        'created_by',
    ];

    public function createdByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    protected static function booted()
    {
        static::creating(function ($paket) {
            if (empty($paket->kode_unik_paket)) {
                $paket->kode_unik_paket = static::generateKodeUnik();
            }
        });
    }

    /**
     * Generate kode unik paket yang tidak akan pernah dipakai ulang,
     * dengan cek baik tabel pakets maupun paket_histori.
     */
    public static function generateKodeUnik(): string
{
    $todayPrefix = now()->format('j/n') . ' PKT-';

    // Ambil nomor terbesar dari tabel pakets untuk hari ini
    $lastAktif = static::whereDate('created_at', now()->toDateString())
        ->selectRaw("MAX(CAST(SUBSTR(kode_unik_paket, INSTR(kode_unik_paket, 'PKT-') + 4) AS INTEGER)) as max_num")
        ->value('max_num');

    // Ambil nomor terbesar dari tabel history_pakets untuk hari ini
    $lastHistori = DB::table('history_pakets')
        ->whereDate('created_at', now()->toDateString())
        ->selectRaw("MAX(CAST(SUBSTR(kode_unik_paket, INSTR(kode_unik_paket, 'PKT-') + 4) AS INTEGER)) as max_num")
        ->value('max_num');

    // Ambil angka terbesar dari keduanya
    $last = max([$lastAktif ?? 0, $lastHistori ?? 0]);

    $nextNumber = $last + 1;

    // Format kode dengan prefix tanggal + nomor berurutan
    return $todayPrefix . str_pad($nextNumber, 2, '0', STR_PAD_LEFT);
}
}