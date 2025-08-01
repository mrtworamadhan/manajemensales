<?php

namespace App\Filament\Exports;

use App\Models\Report;
use App\Models\Order;
use Filament\Actions\Exports\ExportColumn;
use Filament\Actions\Exports\Exporter;
use Filament\Actions\Exports\Models\Export;
use Illuminate\Support\Number;
use Filament\Notifications\Notification;

class ReportExporter extends Exporter
{
    protected static ?string $model = Order::class;

    public static function getColumns(): array
    {
        return [
            ExportColumn::make('order_code')
                ->label('No. Order'),
            ExportColumn::make('user.name')
                ->label('nama'),
            ExportColumn::make('total_amount')
                ->label('Total Harga'),
            ExportColumn::make('order_status')
                ->label('Status Pesanan'),
            ExportColumn::make('Spayment_status')
                ->label('Status Bayar'),
            ExportColumn::make('created_at')
                ->label('Tanggal'),
        ];
    }

    public static function getCompletedNotificationBody(Export $export): string
    {
        $body = 'Your report export has completed and ' . Number::format($export->successful_rows) . ' ' . str('row')->plural($export->successful_rows) . ' exported.';

        if ($failedRowsCount = $export->getFailedRowsCount()) {
            $body .= ' ' . Number::format($failedRowsCount) . ' ' . str('row')->plural($failedRowsCount) . ' failed to export.';
        }
        $recipient = auth()->user();

        Notification::make()
            ->title('Saved successfully')
            ->sendToDatabase($recipient);

        return $body;
    }

    
}
