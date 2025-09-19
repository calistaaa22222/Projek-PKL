<?php

namespace App\Filament\Widgets;

use App\Models\Paket;
use App\Models\HistoryPaket;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Card;

class PaketStats extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getCards(): array
    {
        $start = now()->startOfMonth();
        $end   = now()->endOfMonth();

        $totalBulanIni = Paket::whereBetween('created_at', [$start, $end])->count()
            + HistoryPaket::whereBetween('created_at', [$start, $end])->count();
        $belum = Paket::where('status', 'Belum diterima')->count();
        $sudah = HistoryPaket::where('status_paket', 'Sudah Diterima Pegawai')->count();
        $hariIni = Paket::whereDate('created_at', today())->count()
            + HistoryPaket::whereDate('created_at', today())->count();

        return [
            Card::make('Total Bulan Ini', (string) $totalBulanIni)
                ->description('Semua paket yang tercatat bulan ini')
                ->descriptionIcon('heroicon-m-inbox-arrow-down')
                ->color('info'),

            Card::make('Paket Belum Diterima', (string) $belum)
                ->description('Menunggu diterima karyawan')
                ->descriptionIcon('heroicon-m-clock')
                ->color('warning'),

            Card::make('Paket Sudah Diterima', (string) $sudah)
                ->description('Paket selesai diterima')
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('success'),

            Card::make('Paket Hari Ini', (string) $hariIni)
                ->description('Masuk / diterima hari ini')
                ->descriptionIcon('heroicon-m-calendar-days')
                ->color('primary'),
        ];
    }
}