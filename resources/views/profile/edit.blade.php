@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')
<div class="container mx-auto px-4 py-4 space-y-6">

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
                    <input id="name" class="block mt-1 w-full rounded-md shadow-sm border-gray-300 py-2 px-3" type="text" name="name" value="{{ old('name', $user->name) }}" required autofocus />
                </div>
                <div>
                    <label for="email" class="block font-medium text-sm text-gray-700">Email</label>
                    <input id="email" class="block mt-1 w-full rounded-md shadow-sm border-gray-300 py-2 px-3" type="email" name="email" value="{{ old('email', $user->email) }}" required />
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
                    <input id="current_password" class="block mt-1 w-full rounded-md shadow-sm border-gray-300 py-2 px-3" type="password" name="current_password" />
                </div>
                <div>
                    <label for="new_password" class="block font-medium text-sm text-gray-700">Password Baru</label>
                    <input id="new_password" class="block mt-1 w-full rounded-md shadow-sm border-gray-300 py-2 px-3" type="password" name="new_password" />
                </div>
                <div>
                    <label for="new_password_confirmation" class="block font-medium text-sm text-gray-700">Konfirmasi Password Baru</label>
                    <input id="new_password_confirmation" class="block mt-1 w-full rounded-md shadow-sm border-gray-300 py-2 px-3" type="password" name="new_password_confirmation" />
                </div>
            </div>
        </div>

        <div class="mt-6">
            <button type="submit" class="w-full inline-flex items-center justify-center px-4 py-3 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                Simpan Perubahan
            </button>
        </div>
    </form>
    
    {{-- Tombol Logout Tetap di Bawah --}}
    <div class="bg-white rounded-lg shadow-md p-4">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="w-full text-left text-red-600 font-semibold hover:bg-gray-50 p-2 rounded-lg">
                Keluar (Logout)
            </button>
        </form>
    </div>

</div>
@endsection