<?php

namespace App\Filament\Pages;

use App\Filament\Exports\ReportExporter;
use App\Models\Order;
use App\Filament\Widgets\ReportStatsOverview;
use App\Filament\Widgets\YearlyStatsOverview;
use Filament\Schemas\Schema;
use Filament\Forms\Components\DatePicker;
use Filament\Schemas\Components\Section;
use Filament\Tables\Columns\Summarizers\Sum;
use Filament\Tables\Filters\SelectFilter;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Pages\Page;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Grouping\Group;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Actions\BulkAction;
use Filament\Actions\ExportAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Illuminate\Database\Eloquent\Collection;
use Carbon\Carbon;
use BackedEnum;

class SalesReport extends Page implements HasForms, HasTable
{
    use InteractsWithForms;
    use InteractsWithTable;

    protected string $view = 'filament.pages.sales-report';
    protected static string|BackedEnum|null $navigationIcon = Heroicon::DocumentChartBar;

    protected static ?string $navigationLabel = 'Laporan Penjualan';
    protected static ?string $title = 'Laporan Penjualan';
    public ?array $data = [];
    public function mount(): void
    {
        // Mengisi form dengan nilai default (bulan ini)
        $this->form->fill([
            'startDate' => Carbon::now()->startOfMonth(),
            'endDate' => Carbon::now()->endOfMonth(),
        ]);
    }
    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Section::make('Filter Laporan')
                    ->columns(2)
                    ->schema([
                        DatePicker::make('startDate')
                            ->label('Tanggal Mulai')
                            ->live(), // Membuat form reaktif
                        DatePicker::make('endDate')
                            ->label('Tanggal Selesai')
                            ->live(),
                    ]),
            ])
            ->statePath('data');
    }
    protected function getTableQuery()
    {
        $queryData = $this->form->getState();
        return Order::query()
            ->whereBetween('created_at', [
                $queryData['startDate'] ?? Carbon::now()->startOfMonth(),
                $queryData['endDate'] ?? Carbon::now()->endOfMonth(),
            ]);
    }

    // Method ini akan berjalan setiap kali tabel di-refresh
    public function updatedData($value, $key)
    {
        $this->totalRevenue = $this->getTableQuery()->sum('total_amount');
    }

    public function table(Table $table): Table
    {
        
        // Hitung total saat halaman pertama kali dimuat
        $this->totalRevenue = $this->getTableQuery()->sum('total_amount');
        
        return $table
            ->query(fn() => $this->getTableQuery())
            ->headerActions([
                ExportAction::make()
                    ->exporter(ReportExporter::class)
                ])
            ->defaultGroup('payment_status')
            
            ->columns([
                SelectFilter::make('payment_status')
                    ->multiple()
                    ->options([
                        'lunas' => 'Lunas',
                        'belum_lunas' => 'Belum Lunas',
                    ])
                    ->default('belum_lunas'),
                TextColumn::make('order_code')->label('Kode Order')->searchable(),
                TextColumn::make('user.name')->label('Konsumen')->searchable(),
                TextColumn::make('total_amount')->label('Total Harga')->money('IDR', locale: 'id')->sortable(),
                TextColumn::make('order_status')
                    ->label('Status Pesanan')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                            'pending' => 'gray',
                            'diterima' => 'info',
                            'diproses' => 'warning',
                            'dikirim' => 'warning',
                            'selesai' => 'success',
                            'dibatalkan' => 'danger',
                        }),
                TextColumn::make('payment_status')
                    ->label('Status Bayar')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                            'lunas' => 'success',
                            'belum_lunas' => 'warning',
                        }),
                TextColumn::make('created_at')->label('Tanggal')->dateTime('d M Y')->sortable(),
                TextColumn::make('total_amount')
                    ->summarize(Sum::make()->label('Total'))
            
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
                    ->label('Print Tagihan')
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

    public function getHeaderWidgets(): array
    {
        return [
            YearlyStatsOverview::class,
            ReportStatsOverview::class,
        ];
    }

     protected function getHeaderWidgetsData(): array
    {
        return [
            'pageData' => $this->form->getState(),
        ];
    }

    
}
