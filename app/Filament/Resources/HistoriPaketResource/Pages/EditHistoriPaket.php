<?php

namespace App\Filament\Resources\HistoriPaketResource\Pages;

use App\Filament\Resources\HistoriPaketResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditHistoriPaket extends EditRecord
{
    protected static string $resource = HistoriPaketResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
