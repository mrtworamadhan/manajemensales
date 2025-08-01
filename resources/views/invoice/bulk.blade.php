<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Invoice Massal</title>
    <style>
        body { font-family: 'sans-serif'; margin: 0; padding: 20px; padding-top: 5px; color: #333; }
        .invoice-container { max-width: 800px; margin: 20px, auto; border: 1px solid #eee; padding: 20px; }
        .header h1 { margin: 0; font-size: 2.5em; }
        .details h3 { margin-top: 0; border-bottom: 1px solid #eee; padding-bottom: 5px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .total { text-align: right; font-weight: bold; font-size: 1.2em; }
        .footer { text-align: center; margin-top: 30px; }

        @media print {
            body { padding: 0; margin: 0; }
            .invoice-container { border: none; page-break-after: always; margin: 0; padding: 0; }
            .no-print { display: none; }
        }
        .invoice-container:last-child { page-break-after: auto; }
    </style>
</head>
<body>

    @foreach($orders as $order)
        <div class="invoice-container">
            {{-- Header dengan Layout Tabel --}}
            <table style="width: 100%; border: none; margin-bottom: 30px;">
                <tr style="border: none;">
                    <td style="width: 50%; vertical-align: top; border: none;">
                        @php
                            $logoPath = public_path('images/logo.png');
                            if (file_exists($logoPath)) {
                                $logoType = pathinfo($logoPath, PATHINFO_EXTENSION);
                                $logoData = file_get_contents($logoPath);
                                $logoBase64 = 'data:image/' . $logoType . ';base64,' . base64_encode($logoData);
                            }
                        @endphp
                        @if(isset($logoBase64))
                            <img src="{{ $logoBase64 }}" alt="Logo" style="width: 75px;">
                        @else
                            <h2 style="margin: 0;">Nama Toko</h2>
                        @endif
                    </td>
                    <td style="width: 50%; text-align: right; vertical-align: top; border: none;">
                        <h1 style="margin: 0;">INVOICE</h1>
                        <p style="margin-top: 5px;">Status: <strong style="text-transform: uppercase;">{{ $order->payment_status->getLabel() }}</strong></p>
                    </td>
                </tr>
            </table>

            {{-- Detail Info dengan Layout Tabel --}}
            <table style="width: 100%; border: none; margin-bottom: 30px;">
                <tr style="border: none;">
                    <td style="width: 50%; vertical-align: top; border: none;">
                        <h3>Ditagihkan Kepada:</h3>
                        <p><strong>{{ $order->user->name }}</strong>
                        <br>
                        {{ $order->user->email }}
                        <br>
                        {{ $order->user->phone }}</p>
                    </td>
                    <td style="width: 50%; text-align: right; vertical-align: top; border: none;">
                        <h3>Detail Invoice:</h3>
                        <p><strong>No. Invoice:</strong> {{ $order->order_code }}<br><strong>Tanggal Pesan:</strong> {{ $order->created_at->format('d M Y') }}</p>
                    </td>
                </tr>
            </table>

            <h3>Rincian Pesanan:</h3>
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Produk</th>
                        <th>Unit</th>
                        <th>Jumlah</th>
                        <th>Harga Satuan</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($order->orderDetails as $detail)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $detail->product->name }}</td>
                        <td>{{ $detail->unit }}</td>
                        <td>{{ $detail->quantity }}</td>
                        <td>Rp {{ number_format($detail->price_per_item, 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="total">
                TOTAL: Rp {{ number_format($order->total_amount, 0, ',', '.') }}
            </div>
        </div>
    @endforeach
</body>
</html>