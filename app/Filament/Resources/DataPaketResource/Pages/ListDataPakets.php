<?php
namespace App\Filament\Resources\DataPaketResource\Pages; // harus persis sesuai folder

use App\Filament\Resources\DataPaketResource;
use Filament\Resources\Pages\ListRecords;

class ListDataPakets extends ListRecords
{
    protected static string $resource = DataPaketResource::class;
}
