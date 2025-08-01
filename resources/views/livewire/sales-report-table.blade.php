<div>
    {{-- Form Filter Tanggal --}}
    <div class="p-4 bg-white rounded-lg shadow-md mb-6">
        <h3 class="text-lg font-semibold mb-2">Filter Laporan</h3>
        <div class="flex items-end space-x-4">
            <div>
                <label for="startDate" class="block text-sm font-medium text-gray-700">Tanggal Mulai</label>
                <input type="date" wire:model.live="startDate" id="startDate" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
            </div>
            <div>
                <label for="endDate" class="block text-sm font-medium text-gray-700">Tanggal Selesai</label>
                <input type="date" wire:model.live="endDate" id="endDate" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
            </div>
        </div>
    </div>

    {{-- Hasil Laporan --}}
    <div class="bg-white rounded-lg shadow-md">
        <div class="p-4 border-b">
            <p>Total Pendapatan (Lunas) Periode Ini: 
                <strong class="text-green-600">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</strong>
            </p>
        </div>
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kode Order</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Konsumen</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status Pesanan</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status Bayar</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse ($orders as $order)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap">{{ $order->order_code }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">{{ $order->user->name }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">{{ ucfirst($order->order_status) }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">{{ ucfirst($order->payment_status) }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">{{ $order->created_at->format('d M Y') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-4 text-center text-gray-500">Tidak ada data untuk periode ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>