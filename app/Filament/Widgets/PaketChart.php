<?php

namespace App\Filament\Widgets;

use App\Models\Paket;
use App\Models\HistoryPaket;
use Filament\Widgets\BarChartWidget;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Support\Facades\DB;

class PaketChart extends BarChartWidget
{
    protected static ?string $heading = null;

    public function getHeading(): string
    {
        $periode = $this->getPeriode();
        return 'Jumlah Paket ' . $periode['start']->translatedFormat('F Y');
    }

    /**
     * Dropdown filter (12 bulan terakhir)
     */
    protected function getFilters(): ?array
    {
        $options = [];

        for ($i = 0; $i < 12; $i++) {
            $date = now()->copy()->subMonths($i); // gunakan copy() agar tidak saling mempengaruhi
            $options[$date->format('Y-m')] = $date->translatedFormat('F Y');
        }

        return $options;
    }


    private function getPeriode(): array
    {
        $filter = $this->filter ?? now()->format('Y-m');
        $start = Carbon::createFromFormat('Y-m', $filter)->startOfMonth();
        $end   = Carbon::createFromFormat('Y-m', $filter)->endOfMonth();

        return compact('start', 'end');
    }

    protected function getData(): array
    {
        $periode = $this->getPeriode();
        $start   = $periode['start'];
        $end     = $periode['end'];

        // Label hari (1, 2, 3, ...)
        $labels = [];
        foreach (CarbonPeriod::create($start, '1 day', $end) as $date) {
            $labels[] = $date->format('j');
        }

        // Inisialisasi array data
        $incoming = array_fill(0, count($labels), 0);
        $received = array_fill(0, count($labels), 0);
        $canceled = array_fill(0, count($labels), 0);

        // Paket masuk
        $paketPerHari = Paket::select(DB::raw('DATE(created_at) as tgl'), DB::raw('COUNT(*) as jml'))
            ->whereBetween('created_at', [$start, $end])
            ->groupBy('tgl')
            ->pluck('jml', 'tgl')
            ->toArray();

        // Paket diterima
        $historiPerHari = HistoryPaket::select(DB::raw('DATE(created_at) as tgl'), DB::raw('COUNT(*) as jml'))
            ->whereBetween('created_at', [$start, $end])
            ->groupBy('tgl')
            ->pluck('jml', 'tgl')
            ->toArray();

        // Paket dibatalkan diambil dari HistoryPaket dengan status_paket 'Dibatalkan'
        $canceledPerHari = HistoryPaket::select(DB::raw('DATE(created_at) as tgl'), DB::raw('COUNT(*) as jml'))
            ->where('status_paket', 'Dibatalkan') // <-- sesuaikan dengan database
            ->whereBetween('created_at', [$start, $end])
            ->groupBy('tgl')
            ->pluck('jml', 'tgl')
            ->toArray();


        // Masukkan data ke array sesuai tanggal
        foreach ($paketPerHari as $tgl => $jml) {
            $d = (int) Carbon::parse($tgl)->format('j');
            $idx = array_search((string) $d, $labels, true);
            if ($idx !== false) {
                $incoming[$idx] = (int) $jml;
            }
        }

        foreach ($historiPerHari as $tgl => $jml) {
            $d = (int) Carbon::parse($tgl)->format('j');
            $idx = array_search((string) $d, $labels, true);
            if ($idx !== false) {
                $received[$idx] = (int) $jml;
            }
        }

        foreach ($canceledPerHari as $tgl => $jml) {
            $d = (int) Carbon::parse($tgl)->format('j');
            $idx = array_search((string) $d, $labels, true);
            if ($idx !== false) {
                $canceled[$idx] = (int) $jml;
            }
        }

        return [
            'datasets' => [
                [
                    'type' => 'bar',
                    'label' => 'Paket Masuk',
                    'data' => $incoming,
                    'backgroundColor' => 'rgba(34,197,94,0.7)', // hijau
                    'borderColor' => '#22c55e',
                    'borderWidth' => 1,
                ],
                [
                    'type' => 'bar',
                    'label' => 'Paket Dibatalkan',
                    'data' => $canceled,
                    'backgroundColor' => 'rgba(239,68,68,0.7)', // merah
                    'borderColor' => '#ef4444',
                    'borderWidth' => 1,
                ],
                [
                    'type' => 'line',
                    'label' => 'Paket Diterima',
                    'data' => $received,
                    'borderColor' => '#3b82f6',
                    'backgroundColor' => '#3b82f6',
                    'fill' => false,
                    'tension' => 0.3,
                    'pointRadius' => 4,
                    'pointHoverRadius' => 6,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => [
                'legend' => ['position' => 'bottom'],
            ],
            'scales' => [
                'y' => [
                    'beginAtZero' => true,
                    'ticks' => ['precision' => 0],
                    'grid' => ['display' => true],
                ],
                'x' => [
                    'grid' => ['display' => false],
                ],
            ],
            'maintainAspectRatio' => false,
        ];
    }
}
