@extends('layouts.app')

@section('title', $product->name)

@section('content')
<div 
    x-data="{ 
        selectedUnit: 'satuan',
        quantity: 1,
        priceSatuan: {{ $product->price_satuan }},
        pricePak: {{ $product->price_pak }},
        priceKarton: {{ $product->price_karton }},
        get currentPrice() {
            switch (this.selectedUnit) {
                case 'pak': return this.pricePak;
                case 'karton': return this.priceKarton;
                default: return this.priceSatuan;
            }
        }
    }"
    class="container mx-auto px-4 py-4"
>
    @if (session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
            <span class="block sm:inline">{{ session('error') }}</span>
        </div>
    @endif
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        {{-- Foto Produk --}}
        <img src="{{ $product->photo ? asset('storage/' . $product->photo) : 'https://via.placeholder.com/600x400' }}" alt="{{ $product->name }}" class="w-full h-64 object-cover">

        <div class="p-6">
            {{-- Nama & Stok --}}
            <h1 class="text-2xl font-bold text-gray-800">{{ $product->name }}</h1>
            <p class="text-sm text-gray-500 mt-1">Stok: {{ $product->stock }}</p>

            {{-- Harga Dinamis --}}
            <div class="mt-4">
                <span class="text-3xl font-bold text-indigo-600" x-text="`Rp ${currentPrice.toLocaleString('id-ID')}`"></span>
                <span class="text-lg text-gray-500" x-text="`/ ${selectedUnit}`"></span>
            </div>

            {{-- Deskripsi Lengkap --}}
            <div class="mt-4 text-gray-700">
                {!! nl2br(e($product->description)) !!}
            </div>

            <hr class="my-6">

            {{-- Form Pemesanan --}}
            <form action="{{ route('cart.add', $product->id) }}" method="POST">
                @csrf
                <div class="flex items-center space-x-4">
                    {{-- Pilihan Unit --}}
                    <div>
                        <label for="unit" class="block text-sm font-medium text-gray-700">Unit</label>
                        <select x-model="selectedUnit" id="unit" name="unit" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                            <option value="satuan">Satuan (Rp {{ number_format($product->price_satuan, 0, ',', '.') }})</option>
                            <option value="pak">Pak (Rp {{ number_format($product->price_pak, 0, ',', '.') }})</option>
                            <option value="karton">Karton (Rp {{ number_format($product->price_karton, 0, ',', '.') }})</option>
                        </select>
                    </div>
                    {{-- Jumlah --}}
                    <div>
                        <label for="quantity" class="block text-sm font-medium text-gray-700">Jumlah</label>
                        <input x-model="quantity" type="number" id="quantity" name="quantity" value="1" min="1" class="mt-1 block w-24 border-gray-300 rounded-md shadow-sm">
                    </div>
                </div>

                <div class="mt-6">
                    {{-- Tambahkan kondisi disabled jika stok habis --}}
                    <button 
                        type="submit" 
                        class="w-full text-center bg-indigo-600 text-white py-3 rounded-lg hover:bg-indigo-700 font-semibold disabled:bg-gray-400 disabled:cursor-not-allowed"
                        @if($product->stock <= 0) disabled @endif
                    >
                        {{ $product->stock > 0 ? 'Tambah ke Keranjang' : 'Stok Habis' }}
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>
@endsection