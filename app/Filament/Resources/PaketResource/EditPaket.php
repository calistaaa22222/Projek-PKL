<?php

namespace App\Filament\Resources\PaketResource\Pages;

use App\Filament\Resources\PaketResource;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Auth;

class EditPaket extends EditRecord
{
    protected static string $resource = PaketResource::class;

    protected function afterSave(): void
    {
        // Catat log aktivitas setelah update
        \App\Models\LogAktivitas::create([
            'aksi'       => 'Edit',
            'tabel'      => 'Paket',
            'user_id'    => Auth::id(),
            'keterangan' => 'Mengedit paket dengan kode: ' . $this->record->kode_unik_paket,
        ]);
    }

    protected function getRedirectUrl(): string
    {
        // Setelah edit selesai, langsung balik ke tabel (list paket)
        return $this->getResource()::getUrl('index');
    }
}
