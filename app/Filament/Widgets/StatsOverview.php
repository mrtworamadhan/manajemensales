<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        // Menghitung total pendapatan dari order yang sudah lunas
        $totalRevenue = Order::where('payment_status', 'lunas')->sum('total_amount');

        // Menghitung jumlah pesanan yang statusnya masih 'pending'
        $newOrders = Order::where('order_status', 'pending')->count();

        // Menghitung jumlah user dengan peran 'konsumen'
        $totalCustomers = User::where('role', 'konsumen')->count();

        // Menghitung total semua produk
        $totalProducts = Product::count();

        return [
            Stat::make('Total Pendapatan', 'Rp ' . number_format($totalRevenue, 0, ',', '.'))
                ->description('Dari semua pesanan lunas')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color('success'),

            Stat::make('Pesanan Baru', $newOrders)
                ->description('Perlu diproses')
                ->descriptionIcon('heroicon-m-shopping-cart')
                ->color('warning'),

            Stat::make('Jumlah Pelanggan', $totalCustomers)
                ->description('Total konsumen terdaftar')
                ->descriptionIcon('heroicon-m-users')
                ->color('info'),

            Stat::make('Jumlah Produk', $totalProducts)
                ->description('Total jenis produk')
                ->descriptionIcon('heroicon-m-archive-box')
                ->color('gray'),
        ];
    }
}