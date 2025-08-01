@extends('layouts.app')

@section('title', 'Keranjang Belanja')

@section('content')
<div class="container mx-auto px-4 py-4">

    {{-- Pesan Sukses --}}
    @if (session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif

    @if (count($cartItems) > 0)
        <div class="bg-white rounded-lg shadow-md p-4 space-y-4">
            @foreach ($cartItems as $item)
                <div class="flex items-center space-x-4 border-b pb-4 last:border-b-0 last:pb-0">
                    {{-- Gambar --}}
                    <img src="{{ $item->attributes->photo ? asset('storage/' . $item->attributes->photo) : 'https://via.placeholder.com/150' }}" alt="{{ $item->name }}" class="w-16 h-16 rounded object-cover">

                    {{-- Info Produk --}}
                    <div class="flex-grow">
                        <p class="font-semibold">{{ $item->name }}</p>
                        <p class="text-sm text-gray-500">Unit: {{ $item->attributes->unit }}</p>
                        <p class="text-sm font-bold text-indigo-600">Rp {{ number_format($item->price, 0, ',', '.') }}</p>
                    </div>

                    {{-- Aksi (Update Qty & Hapus) --}}
                    <div class="flex items-center space-x-2">
                        <form action="{{ route('cart.update', $item->id) }}" method="POST" class="flex items-center space-x-2">
                            @csrf
                            <input type="number" name="quantity" value="{{ $item->quantity }}" class="w-16 text-center border-gray-300 rounded-md shadow-sm">
                            <button type="submit" class="p-1 text-xs bg-blue-500 text-white rounded hover:bg-blue-600">Update</button>
                        </form>
                        <a href="{{ route('cart.remove', $item->id) }}" class="p-2 text-red-500 hover:text-red-700">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Total & Tombol Checkout --}}
        <div class="mt-6 bg-white rounded-lg shadow-md p-4">
            <div class="flex justify-between items-center">
                <span class="text-lg font-semibold">Total:</span>
                <span class="text-xl font-bold text-indigo-600">Rp {{ number_format(Cart::getTotal(), 0, ',', '.') }}</span>
            </div>
            <form action="{{ route('cart.checkout') }}" method="POST" class="mt-4">
                @csrf
                <button type="submit" class="block w-full text-center bg-indigo-600 text-white py-3 rounded-lg hover:bg-indigo-700">
                    Buat Pesanan Sekarang
                </button>
            </form>
        </div>

    @else
        {{-- Tampilan Keranjang Kosong --}}
        <div class="text-center py-20">
            <p class="text-gray-500">Keranjang belanja Anda masih kosong.</p>
            <a href="{{ route('katalog') }}" class="mt-4 inline-block bg-indigo-600 text-white py-2 px-4 rounded-lg hover:bg-indigo-700">
                Mulai Belanja
            </a>
        </div>
    @endif
</div>
@endsection