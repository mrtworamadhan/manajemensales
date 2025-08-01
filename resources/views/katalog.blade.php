@extends('layouts.app')

@section('title', 'SalesApp')

@section('content')
    <div class="container mx-auto px-4">
        <div class="mb-4">
            <form action="{{ route('katalog') }}" method="GET" class="relative">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3">
                    <svg class="w-5 h-5 text-gray-400" viewBox="0 0 24 24" fill="none"><path d="M21 21L15 15M17 10C17 13.866 13.866 17 10 17C6.13401 17 3 13.866 3 10C3 6.13401 6.13401 3 10 3C13.866 3 17 6.13401 17 10Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                </span>
                <input type="text" name="search" class="w-full py-2 pl-10 pr-4 border-2 border-gray-400 text-gray-700 bg-gray-100 rounded-lg focus:outline-none focus:bg-white focus:ring focus:ring-indigo-200" placeholder="Cari produk..." value="{{ request('search') }}">
            </form>
        </div>
        {{-- Grid untuk produk --}}
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
            @forelse ($products as $product)
                <div class="bg-white rounded-lg shadow-md overflow-hidden flex flex-col">
                {{-- Bagian yang bisa diklik --}}
                <a href="{{ route('produk.show', $product) }}">
                    <img src="{{ $product->photo ? asset('storage/' . $product->photo) : 'https://via.placeholder.com/300' }}" alt="{{ $product->name }}" class="w-full h-32 object-cover">

                    <div class="p-4">
                        <h3 class="text-md font-semibold text-gray-800 truncate">{{ $product->name }}</h3>
                        <p class="text-gray-600 text-sm mt-1 h-10">{{ Str::limit($product->description, 50) }}</p>

                        <div class="mt-4">
                            <span class="text-lg font-bold text-indigo-600">Rp {{ number_format($product->price_satuan, 0, ',', '.') }}</span>
                            <span class="text-sm text-gray-500">/ satuan</span>
                        </div>
                    </div>
                </a>

                <div class="p-4 pt-0">
                    {{-- Tampilkan warning jika stok habis --}}
                    @if($product->stock <= 0)
                        <div class="w-full text-center block bg-red-100 text-red-700 py-2 rounded-lg text-sm font-semibold">
                            Stok Habis
                        </div>
                    @else
                        <a href="{{ route('produk.show', $product) }}" class="w-full text-center block bg-gray-100 text-gray-800 py-2 rounded-lg hover:bg-gray-200 text-sm font-semibold">
                            Lihat Detail
                        </a>
                    @endif
                </div>
            </div>
            @empty
                <div class="col-span-full text-center text-gray-500">
                    <p>Belum ada produk yang tersedia.</p>
                </div>
            @endforelse
            
        </div>
    </div>
@endsection