<?php

namespace App\Filament\Resources\PaketResource\Pages;

use App\Filament\Resources\PaketResource;
use App\Models\Paket;
use App\Models\LogAktivitas;
use Filament\Resources\Pages\CreateRecord;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Services\WablasService;

class CreatePaket extends CreateRecord
{
    protected static string $resource = PaketResource::class;

    /**
     * Mutasi data form sebelum create.
     */
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $tanggal = Carbon::now()->format('n/j');
        $jumlahHariIni = Paket::whereDate('created_at', Carbon::today())->count() + 1;
        $data['kode_unik_paket'] = "{$tanggal} PKT-{$jumlahHariIni}";

        return $data;
    }

    /**
     * Notifikasi setelah berhasil create.
     */
    protected function getCreatedNotificationTitle(): ?string
    {
        return 'Paket berhasil ditambahkan ✅';
    }

    /**
     * Aksi setelah record berhasil dibuat.
     */
    protected function afterCreate(): void
    {
        $user   = Auth::user();
        $record = $this->record; // record paket baru

        // 1. Catat ke log aktivitas (safely)
        try {
            LogAktivitas::create([
                'aksi'       => 'Tambah',
                'tabel'      => 'Paket',
                'keterangan' => "Admin {$user->name} menambahkan paket baru dengan kode {$record->kode_unik_paket}",
                'user_id'    => $user->id,
                'created_at' => now(),
            ]);
        } catch (\Throwable $e) {
            Log::error("Gagal menyimpan LogAktivitas: " . $e->getMessage());
        }

        // 2. Kirim pesan WhatsApp lewat Wablas dan catat hasilnya
        try {
            $pesan = "Halo {$record->nama_karyawan}, paket baru dengan kode {$record->kode_unik_paket} telah sampai di Pos Satpam.";

            // Panggil service Wablas
            $response = app(\App\Services\WablasService::class)
                ->sendMessage($record->nohp, $pesan);

            // Simpan hasil response ke log
            Log::info("Respon Wablas: ", $response);

            if (!empty($response['status']) && $response['status'] === true) {
                Log::info("Pesan WA berhasil dikirim ke {$record->nohp}");
            } else {
                Log::error("Gagal kirim WA ke {$record->nohp}. Response: " . json_encode($response));
            }
        } catch (\Throwable $e) {
            Log::error("Exception kirim WA ke {$record->nohp}: " . $e->getMessage());
        }
    }

    /**
     * Redirect setelah create berhasil.
     */
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}