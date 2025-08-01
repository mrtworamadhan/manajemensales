<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Support\RawJs;
use Filament\Schemas\Schema;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->schema([
                TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                TextInput::make('brand')
                    ->maxLength(255),

                FileUpload::make('photo')
                    ->disk('public')
                    ->directory('product-photos')
                    ->visibility('public'),

                Textarea::make('description')
                    ->rows(3), // Mengatur tinggi field

                // Menggunakan format uang Rupiah saat input

                TextInput::make('price_satuan')
                    ->required()
                    ->prefix('Rp')
                    ->mask(RawJs::make('$money($input)'))
                    ->stripCharacters(',')
                    ->numeric(),

                TextInput::make('price_pak')
                    ->required()
                    ->prefix('Rp')
                    ->mask(RawJs::make('$money($input)'))
                    ->stripCharacters(',')
                    ->numeric(),
                    
                TextInput::make('price_karton')
                    ->required()
                    ->prefix('Rp')
                    ->mask(RawJs::make('$money($input)'))
                    ->stripCharacters(',')
                    ->numeric(),

                TextInput::make('stock')
                    ->required()
                    ->numeric(),
                TextInput::make('pak_contains')
                    ->label('Isi per Pak')
                    ->required()
                    ->numeric()
                    ->default(10),
                TextInput::make('karton_contains')
                    ->label('Isi per Karton')
                    ->required()
                    ->numeric()
                    ->default(100),
            ]);
    }
}
