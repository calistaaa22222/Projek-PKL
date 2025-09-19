<?php

namespace App\Filament\Resources\DataPaketResource\Pages;

use App\Filament\Resources\DataPaketResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditDataPaket extends EditRecord
{
    protected static string $resource = DataPaketResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
