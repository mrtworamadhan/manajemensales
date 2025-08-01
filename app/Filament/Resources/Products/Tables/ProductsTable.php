<?php

namespace App\Filament\Resources\Products\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Contracts\View\View;
use Filament\Tables\Columns\ImageColumn;


class ProductsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('brand')
                    ->searchable(),
                ImageColumn::make('photo')
                    ->disk('public')
                    ->visibility('public')
                    ->url(fn ($record) => asset('storage/uploads/' . $record->photo))
                    ->square(),
                TextColumn::make('description')
                    ->limit(30)
                    ->wrap()
                    ->label('Deskripsi'),
                TextColumn::make('price_satuan')
                    ->money('IDR', locale: 'id')
                    ->sortable(),
                TextColumn::make('price_pak')
                    ->money('IDR', locale: 'id')
                    ->sortable(),
                TextColumn::make('price_karton')
                    ->money('IDR', locale: 'id')
                    ->sortable(),
                TextColumn::make('stock')
                    ->numeric()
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
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
