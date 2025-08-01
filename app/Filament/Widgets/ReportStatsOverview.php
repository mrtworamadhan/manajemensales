<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use Carbon\Carbon;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Filament\Pages\SalesReport; // <-- Import halaman laporan

class ReportStatsOverview extends BaseWidget
{
    // Properti untuk menerima data filter dari halaman laporan
    public ?array $pageData = [];

    protected function getStats(): array
    {
        // Ambil tanggal dari state form di halaman laporan
        $startDate = $this->pageData['startDate'] ?? Carbon::now()->startOfMonth();
        $endDate = $this->pageData['endDate'] ?? Carbon::now()->endOfMonth();

        // Buat query dasar
        $query = Order::whereBetween('created_at', [$startDate, $endDate]);

        // Hitung setiap metrik
        $totalLunas = (clone $query)->where('payment_status', 'lunas')->sum('total_amount');
        $totalTunggakan = (clone $query)->where('payment_status', 'belum_lunas')->sum('total_amount');
        $omzetTotal = $totalLunas + $totalTunggakan;

        return [
            Stat::make('Omzet Total', 'Rp '.number_format($omzetTotal, 0, ',', '.'))
                ->description('Total dari Lunas + Tunggakan')
                ->color('primary'),
            Stat::make('Total Lunas', 'Rp '.number_format($totalLunas, 0, ',', '.'))
                ->description('Pendapatan yang sudah diterima')
                ->color('success'),
            Stat::make('Total Tunggakan', 'Rp '.number_format($totalTunggakan, 0, ',', '.'))
                ->description('Piutang yang belum dibayar')
                ->color('danger'),
        ];
    }
}