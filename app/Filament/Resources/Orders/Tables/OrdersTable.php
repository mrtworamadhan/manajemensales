<?php

namespace App\Filament\Resources\Orders\Tables;

use App\Models\Order;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\SelectColumn;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Actions\BulkAction;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasColor;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Actions\Action;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Collection;

class OrdersTable
{
   
    public static function configure(Table $table): Table
    {
        
        return $table
            ->defaultGroup('order_status')
            ->columns([
                TextColumn::make('order_code')
                    ->searchable()
                    ->sortable(),

                // Menampilkan nama user/konsumen yang pesan
                TextColumn::make('user.name')
                    ->label('Konsumen')
                    ->searchable()
                    ->sortable(),

                // Menampilkan total harga dalam format Rupiah
                TextColumn::make('total_amount')
                    ->label('Total Harga')
                    ->money('IDR', locale: 'id')
                    ->sortable(),

                // Kolom untuk mengubah status order langsung dari tabel
                SelectColumn::make('order_status')
                    ->label('Status Pesanan')
                    ->options([
                        'pending' => 'Pending',
                        'diproses' => 'Diproses',
                        'dikirim' => 'Dikirim',
                        'selesai' => 'Selesai',
                        'dibatalkan' => 'Dibatalkan',
                    ])
                    ->sortable(),
                

                // Kolom untuk mengubah status pembayaran
                SelectColumn::make('payment_status')
                    ->label('Status Bayar')
                    ->options([
                        'belum_lunas' => 'Belum Lunas',
                        'lunas' => 'Lunas',
                    ])
                    ->sortable(),

                TextColumn::make('created_at')
                    ->label('Tanggal Pesan')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                ViewAction::make()
                    ->label(''),                
                EditAction::make()
                    ->label(''),
                DeleteAction::make()
                    ->label(''),
                ViewAction::make('print_invoice')
                    ->label('')
                    ->icon('heroicon-o-printer')
                    ->url(fn (Order $record) => route('invoice.show', $record))
                    ->openUrlInNewTab(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    BulkAction::make('print_bulk_invoice')
                    ->label('Print Invoices')
                    ->icon('heroicon-o-printer')
                    ->action(function (Collection $records) {
                        // Membuat URL dengan parameter array dari ID order yang dipilih
                        $url = route('invoice.bulkShow', ['orders' => $records->pluck('id')->toArray()]);
                        // Mengarahkan pengguna ke URL tersebut di tab baru
                        return redirect($url)->with('new-tab', true);
                    }),
                ]),
            ]);
    }
    
}
