@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')
{{-- Kita bungkus semua dengan satu div x-data --}}
<div x-data="{ deleteModalOpen: false }" class="container mx-auto px-4 py-4 space-y-6">

    <form action="{{ route('profile.update') }}" method="POST">
        @csrf
        @method('PATCH')

        {{-- Pesan Sukses --}}
        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        @endif
        
        {{-- Menampilkan Error Validasi --}}
        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Form Update Info Profil --}}
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-xl font-bold text-gray-800 mb-4">Informasi Akun</h2>
            <div class="space-y-4">
                <div>
                    <label for="name" class="block font-medium text-sm text-gray-700">Nama</label>
                    <input id="name" class="block mt-1 w-full rounded-md shadow-sm border-2 border-gray-300 py-2 px-3" type="text" name="name" value="{{ old('name', $user->name) }}" required autofocus />
                </div>
                <div>
                    <label for="email" class="block font-medium text-sm text-gray-700">Email</label>
                    <input id="email" class="block mt-1 w-full rounded-md shadow-sm border-2 border-gray-300 py-2 px-3" type="email" name="email" value="{{ old('email', $user->email) }}" required />
                </div>
                <div class="mt-4">
                    <label for="phone" class="block font-medium text-sm text-gray-700">Nomor Telepon</label>
                    <input id="phone" class="block mt-1 w-full rounded-md shadow-sm border-gray-300 py-2 px-3" type="tel" name="phone" value="{{ old('phone', $user->phone) }}" />
                </div>
            </div>
        </div>

        {{-- Form Update Password --}}
        <div class="bg-white rounded-lg shadow-md p-6 mt-6">
            <h2 class="text-xl font-bold text-gray-800 mb-4">Ubah Password</h2>
            <p class="text-sm text-gray-600 mb-4">Kosongkan jika Anda tidak ingin mengubah password.</p>
            <div class="space-y-4">
                <div>
                    <label for="current_password" class="block font-medium text-sm text-gray-700">Password Saat Ini</label>
                    <input id="current_password" class="block mt-1 w-full rounded-md shadow-sm border-2 border-gray-300 py-2 px-3" type="password" name="current_password" />
                </div>
                <div>
                    <label for="new_password" class="block font-medium text-sm text-gray-700">Password Baru</label>
                    <input id="new_password" class="block mt-1 w-full rounded-md shadow-sm border-2 border-gray-300 py-2 px-3" type="password" name="new_password" />
                </div>
                <div>
                    <label for="new_password_confirmation" class="block font-medium text-sm text-gray-700">Konfirmasi Password Baru</label>
                    <input id="new_password_confirmation" class="block mt-1 w-full rounded-md shadow-sm border-2 border-gray-300 py-2 px-3" type="password" name="new_password_confirmation" />
                </div>
            </div>
        </div>

        <div class="mt-6">
            <button type="submit" class="w-full inline-flex items-center justify-center px-4 py-3 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                Simpan Perubahan
            </button>
        </div>
    </form>
    
    {{-- Tombol Logout --}}
    <div class="bg-white rounded-lg shadow-md p-4">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="w-full text-left text-red-600 font-semibold hover:bg-gray-50 p-2 rounded-lg">
                Keluar (Logout)
            </button>
        </form>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6 mt-6">
        <h2 class="text-xl font-bold text-red-600 mb-2">Zona Berbahaya</h2>
        <p class="text-sm text-gray-600 mb-4">Tindakan ini tidak dapat diurungkan. Semua data pesanan Anda akan dihapus secara permanen.</p>
        <button @click="deleteModalOpen = true" type="button" class="inline-flex items-center justify-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700">
            Hapus Akun
        </button>
    </div>

    <div 
        x-show="deleteModalOpen" 
        x-transition 
        class="fixed inset-0 z-10 overflow-y-auto" 
        style="display: none;"
    >
        <div class="flex items-center justify-center min-h-screen">
            {{-- Latar Belakang Overlay dengan @click.away --}}
            <div 
                x-show="deleteModalOpen" 
                @click="deleteModalOpen = false" 
                class="fixed inset-0 bg-gray-500 bg-opacity-75"
            ></div>

            {{-- Kotak Modal dengan @click.stop --}}
            <div 
                @click.stop 
                class="bg-white rounded-lg overflow-hidden shadow-xl transform transition-all sm:max-w-lg sm:w-full"
            >
                <div class="bg-white px-4 pt-5 pb-4 sm:p-6">
                    <div class="sm:flex sm:items-start">
                        <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
                            <svg class="h-6 w-6 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
                        </div>
                        <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                            <h3 class="text-lg leading-6 font-medium text-gray-900">Hapus Akun</h3>
                            <div class="mt-2">
                                <p class="text-sm text-gray-500">Apakah Anda yakin? Untuk konfirmasi, masukkan password Anda.</p>
                            </div>
                        </div>
                    </div>
                    <form action="{{ route('profile.destroy') }}" method="POST" class="mt-4">
                        @csrf
                        @method('DELETE')
                        <div>
                            <label for="password_delete" class="sr-only">Password</label>
                            <input type="password" name="password" id="password_delete" class="block w-full rounded-md shadow-sm border-gray-300 py-2 px-3" placeholder="Masukkan password Anda" required>
                        </div>
                        <div class="mt-5 sm:mt-4 sm:flex sm:flex-row-reverse">
                            <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-red-600 text-base font-medium text-white hover:bg-red-700 sm:ml-3 sm:w-auto sm:text-sm">
                                Konfirmasi Hapus Akun
                            </button>
                            <button @click="deleteModalOpen = false" type="button" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 sm:mt-0 sm:w-auto sm:text-sm">
                                Batal
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection