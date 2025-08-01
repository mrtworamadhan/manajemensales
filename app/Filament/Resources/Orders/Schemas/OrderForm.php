<?php

namespace App\Filament\Resources\Orders\Schemas;

use App\Filament\Resources\OrderResource\Pages;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Tables\Actions\BulkActionGroup;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\DeleteBulkAction;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Columns\SelectColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use Filament\Support\RawJs;


class OrderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->schema([
            Select::make('user_id')
                ->label('Konsumen')
                ->options(User::where('role', 'konsumen')->pluck('name', 'id'))
                ->searchable()
                ->required(),

            Repeater::make('orderDetails')
                ->relationship()
                ->schema([
                    Select::make('product_id')
                        ->label('Produk')
                        ->options(Product::all()->pluck('name', 'id'))
                        ->required()
                        ->searchable()
                        ->distinct()
                        ->disableOptionsWhenSelectedInSiblingRepeaterItems()
                        ->live() // Buat field ini reaktif
                        ->afterStateUpdated(fn (Get $get, Set $set) => self::updateTotals($get, $set)),

                    Select::make('unit')
                        ->options(['satuan' => 'Satuan', 'pak' => 'Pak', 'karton' => 'Karton'])
                        ->required()
                        ->live()
                        ->afterStateUpdated(fn (Get $get, Set $set) => self::updateTotals($get, $set)),

                    TextInput::make('quantity')
                        ->label('Jumlah')
                        ->numeric()
                        ->required()
                        ->default(1)
                        ->live()
                        ->afterStateUpdated(fn (Get $get, Set $set) => self::updateTotals($get, $set)),

                    // Field-field ini akan diisi otomatis oleh updateTotals()
                    Hidden::make('price_per_item')->default(0),
                    Hidden::make('subtotal')->default(0),

                    // Tampilkan subtotal agar admin bisa lihat, tapi tidak bisa diedit
                    TextInput::make('subtotal_display')
                        ->label('Subtotal')
                        ->prefix('Rp')
                        ->mask(RawJs::make('$money($input)'))
                        ->readOnly()
                        ->disabled(),

                ])
                ->columns(4)
                ->addActionLabel('Tambah Produk')
                ->live() // Buat seluruh repeater reaktif untuk menghitung total
                ->afterStateUpdated(function (Get $get, Set $set) {
                    $total = 0;
                    foreach ($get('orderDetails') as $item) {
                        $total += $item['subtotal'] ?? 0;
                    }
                    $set('total_amount', $total);
                }),

            TextInput::make('total_amount')
                ->label('Total Keseluruhan')
                ->prefix('Rp')
                ->mask(RawJs::make('$money($input)'))
                ->readOnly(),

            Hidden::make('order_code')->default(fn () => 'INV-'.now()->format('Ymd').'-'.strtoupper(Str::random(4))),
        ]);
    }
    public static function updateTotals(Get $get, Set $set): void
    {
        $product = Product::find($get('product_id'));
        $unit = $get('unit');
        $quantity = (int) $get('quantity');

        if ($product && $unit && $quantity) {
            $price = match ($unit) {
                'pak' => $product->price_pak,
                'karton' => $product->price_karton,
                default => $product->price_satuan,
            };
            $subtotal = $price * $quantity;

            $set('price_per_item', $price);
            $set('subtotal', $subtotal);
            $set('subtotal_display', $subtotal); 
        }
    }
}
