<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">
    <link rel="icon" href="{{ asset('images/favicon.png') }}" type="image/png">

    <title>@yield('title', 'Sales App')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        /* Memastikan konten tidak tertutup oleh header dan bottom bar */
        body {
            padding-top: 5rem; /* Sesuaikan dengan tinggi header */
            padding-bottom: 5rem; /* Sesuaikan dengan tinggi navbar */
        }
    </style>
</head>
<body class="bg-gray-100">

    {{-- Header Halaman dengan Search Bar --}}
    <header class="bg-white shadow-sm fixed top-0 w-full z-10 p-4">
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            <h1 class="text-lg font-semibold text-gray-900">
                @yield('title')
            </h1>
            {{-- Search Bar --}}
        </div>
    </header>

    {{-- Konten Utama --}}
    <main>
        @yield('content')
    </main>

    {{-- Bottom Navigation Bar (4 Tombol & Center) --}}
    <nav class="fixed bottom-0 inset-x-0 bg-white border-t border-gray-200 flex justify-around">
        {{-- Tombol Home (Katalog) --}}
        <a href="{{ route('katalog') }}" class="flex flex-col items-center justify-center w-full pt-2 pb-1 text-sm {{ request()->routeIs('katalog') ? 'text-indigo-600' : 'text-gray-500' }} hover:text-indigo-600">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" /></svg>
            <span>Home</span>
        </a>
        
        {{-- Tombol Keranjang (Nanti kita buat halamannya) --}}
        <a href="{{ route('cart.index') }}" class="flex flex-col items-center justify-center w-full pt-2 pb-1 text-sm {{ request()->routeIs('cart.index') ? 'text-indigo-600' : 'text-gray-500' }} hover:text-indigo-600">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
            <span>Keranjang</span>
        </a>
        
        {{-- Tombol Histori --}}
        <a href="{{ route('history.index') }}" class="flex flex-col items-center justify-center w-full pt-2 pb-1 text-sm {{ request()->routeIs('history.index') ? 'text-indigo-600' : 'text-gray-500' }} hover:text-indigo-600">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" /></svg>
            <span>Histori</span>
        </a>

        {{-- Tombol Profil (Nanti logout ada di sini) --}}
        <a href="{{ route('profile.index') }}" class="flex flex-col items-center justify-center w-full pt-2 pb-1 text-sm {{ request()->routeIs('profile.index') ? 'text-indigo-600' : 'text-gray-500' }} hover:text-indigo-600">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
            <span>Profil</span>
        </a>
    </nav>

</body>
</html>