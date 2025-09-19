<?php

namespace App\Filament\Pages;

use App\Filament\Widgets\PaketStats;
use App\Filament\Widgets\PaketChart;
use Filament\Pages\Dashboard as BaseDashboard;

class Dashboard extends BaseDashboard
{
    protected static ?string $navigationIcon = 'heroicon-o-home';
    protected static ?string $navigationLabel = 'Dashboard';
    protected static ?int $navigationSort = 0;

    protected static string $view = 'filament.pages.dashboard';

    public function getWidgets(): array
    {
        return [
            PaketStats::class,  // card paket
            PaketChart::class,  // grafik bar chart
        ];
    }
}
