<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use Carbon\Carbon;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class YearlyStatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        // Buat query dasar untuk tahun ini
        $query = Order::whereYear('created_at', Carbon::now()->year);

        // Hitung setiap metrik
        $totalLunas = (clone $query)->where('payment_status', 'lunas')->sum('total_amount');
        $totalTunggakan = (clone $query)->where('payment_status', 'belum_lunas')->sum('total_amount');
        $omzetTotal = $totalLunas + $totalTunggakan;

        return [
            Stat::make('Omzet Total (Tahun Ini)', 'Rp '.number_format($omzetTotal, 0, ',', '.'))
                ->color('primary'),
            Stat::make('Total Lunas (Tahun Ini)', 'Rp '.number_format($totalLunas, 0, ',', '.'))
                ->color('success'),
            Stat::make('Total Tunggakan (Tahun Ini)', 'Rp '.number_format($totalTunggakan, 0, ',', '.'))
                ->color('danger'),
        ];
    }
}