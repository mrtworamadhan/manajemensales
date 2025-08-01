<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class InvoiceController extends Controller
{
    public function show(Order $order)
    {
        // Mengambil data order beserta relasinya (user dan orderDetails)
        $pdf = Pdf::setOption(['isRemoteEnabled' => true])
                  ->loadView('invoice.show', compact('order'));
        // --- AKHIR PERUBAHAN ---

        return $pdf->stream('invoice-'.$order->order_code.'.pdf');
    }

    public function bulkShow(Request $request)
    {
        // Ambil ID order dari parameter URL
        $orderIds = $request->input('orders', []);

        if (empty($orderIds)) {
            abort(404, 'Tidak ada order yang dipilih.');
        }

        // Ambil semua data order yang dipilih beserta relasinya
        $orders = Order::with('user', 'orderDetails.product')->whereIn('id', $orderIds)->get();

        // --- PERUBAHAN DI SINI ---
        $pdf = Pdf::setOption(['isRemoteEnabled' => true])
                  ->loadView('invoice.bulk', compact('orders'));
        // --- AKHIR PERUBAHAN ---

        return $pdf->stream('invoice-massal-'.now()->format('d-m-Y').'.pdf');
    }

    public function downloadReportPdf(Request $request)
    {
        // Validasi dan ambil tanggal dari request
        $startDate = $request->input('start_date', Carbon::now()->startOfMonth()->toDateString());
        $endDate = $request->input('end_date', Carbon::now()->endOfMonth()->toDateString());

        // Ambil data order berdasarkan rentang tanggal
        $orders = Order::with('user')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->latest()
            ->get();

        // Hitung total
        $totalRevenue = $orders->where('payment_status', 'lunas')->sum('total_amount');

        // Buat PDF dari view
        $pdf = Pdf::loadView('invoice.report', compact('orders', 'startDate', 'endDate', 'totalRevenue'));

        // Download PDF
        return $pdf->download('laporan-penjualan-'.$startDate.'-sd-'.$endDate.'.pdf');
    }
}
