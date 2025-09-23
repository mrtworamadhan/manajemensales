@extends('layouts.app')

@section('title', 'Riwayat Pesanan')

@section('content')
<div class="container mx-auto px-4 py-4 space-y-4">

    @forelse ($orders as $order)
        {{-- Kartu untuk setiap pesanan, menggunakan Alpine.js untuk toggle --}}
        <div x-data="{ open: false }" class="bg-white rounded-lg shadow-md overflow-hidden">
            {{-- Bagian Header Kartu (yang bisa diklik) --}}
            <div @click="open = !open" class="p-4 flex justify-between items-center cursor-pointer">
                <div>
                    <p class="font-semibold text-gray-800">{{ $order->order_code }}</p>
                    <p class="text-sm text-gray-500">{{ $order->created_at->format('d M Y, H:i') }}</p>
                    <span class="mt-2 inline-block px-2 py-1 text-xs font-semibold rounded-full 
                        {{ $order->order_status === 'selesai' ? 'bg-green-100 text-green-800' : ($order->order_status === 'dibatalkan' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800') }}">
                        {{ ucfirst($order->order_status->value) }}
                    </span>
                </div>
                <div class="text-right">
                    <p class="font-bold text-indigo-600">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</p>
                    <svg :class="{'rotate-180': open}" class="w-5 h-5 text-gray-500 mt-1 inline-block transform transition-transform" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </div>
            </div>

            {{-- Bagian Detail Produk (yang bisa disembunyikan/ditampilkan) --}}
            <div x-show="open" x-transition class="border-t border-gray-200 p-4 bg-gray-50">
                <h4 class="font-semibold mb-2">Detail Produk:</h4>
                <ul class="space-y-2">
                    @foreach ($order->orderDetails as $detail)
                        <li class="flex justify-between text-sm">
                            <span>{{ $detail->product->name }} ({{ $detail->quantity }} {{ $detail->unit }})</span>
                            <span>Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    @empty
        <div class="text-center py-20">
            <p class="text-gray-500">Anda belum pernah melakukan pesanan.</p>
            <a href="{{ route('katalog') }}" class="mt-4 inline-block bg-indigo-600 text-white py-2 px-4 rounded-lg hover:bg-indigo-700">
                Mulai Belanja
            </a>
        </div>
    @endforelse

</div>
@endsection