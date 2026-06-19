@extends('layouts.app')

@section('title', 'Profil Saya - Sadam Art')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        <h1 class="text-3xl font-bold text-gray-800 mb-8">Profil Saya</h1>

        <!-- Success Popup -->
        @if(session('success'))
            <div id="successPopup" class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center">
                <div class="bg-white rounded-lg shadow-2xl p-6 max-w-md w-full mx-4 transform transition-all animate-fade-in-up">
                    <div class="text-center">
                        <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-green-100 mb-4">
                            <svg class="h-6 w-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">Berhasil</h3>
                        <p class="text-sm text-gray-600 mb-6">{{ session('success') }}</p>
                        <button onclick="closeSuccessPopup()" 
                                class="w-full bg-green-600 text-white px-4 py-2 rounded-lg font-semibold hover:bg-green-700 transition duration-200">
                            Tutup
                        </button>
                    </div>
                </div>
            </div>
        @endif

        <div id="clientValidationPopup" class="fixed inset-0 bg-black bg-opacity-50 z-50 items-center justify-center hidden">
            <div class="bg-white rounded-lg shadow-2xl p-6 max-w-md w-full mx-4 transform transition-all animate-fade-in-up">
                <div class="text-center">
                    <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100 mb-4">
                        <svg class="h-6 w-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Terjadi Kesalahan</h3>
                    <div class="text-sm text-gray-600 mb-6 text-left max-h-60 overflow-y-auto">
                        <ul id="clientValidationList" class="list-disc list-inside space-y-1"></ul>
                    </div>
                    <button id="closeClientValidation" class="w-full bg-red-600 text-white px-4 py-2 rounded-lg font-semibold hover:bg-red-700 transition duration-200">Tutup</button>
                </div>
            </div>
        </div>

        <!-- Validation Errors Popup -->
        @if($errors->any())
            <div id="validationPopup" class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center">
                <div class="bg-white rounded-lg shadow-2xl p-6 max-w-md w-full mx-4 transform transition-all animate-fade-in-up">
                    <div class="text-center">
                        <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100 mb-4">
                            <svg class="h-6 w-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">Terjadi Kesalahan</h3>
                        <div class="text-sm text-gray-600 mb-6 text-left max-h-60 overflow-y-auto">
                            <ul class="list-disc list-inside space-y-1">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                        <button onclick="closeValidationPopup()" 
                                class="w-full bg-red-600 text-white px-4 py-2 rounded-lg font-semibold hover:bg-red-700 transition duration-200">
                            Tutup
                        </button>
                    </div>
                </div>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Sidebar Menu -->
            <div class="lg:col-span-1 animate-fade-in-left">
                <div class="bg-white rounded-lg shadow-md border border-gray-200 overflow-hidden transform hover:shadow-xl transition-all duration-300">
                    <!-- User Info Header -->
                    <div class="bg-[#CDC6BF] p-6 text-center">
                        <div class="w-20 h-20 bg-white rounded-full mx-auto mb-3 flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-[#502B1C]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        </div>
                        <h3 class="font-bold text-gray-800 text-lg">{{ $pengguna->nama }}</h3>
                        <p class="text-sm text-gray-600">{{ $pengguna->email }}</p>
                    </div>

                    <!-- Menu List -->
                    <nav class="p-2">
                        <a href="{{ route('profil') }}" 
                           class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-gray-50 rounded-lg transition-all duration-200 transform hover:translate-x-1 {{ request()->routeIs('profil') && !request()->query('edit') ? 'bg-gray-100 font-semibold' : '' }}">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                            Profil Saya
                        </a>

                        <a href="{{ route('profil') }}?edit=true" 
                           class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-gray-50 rounded-lg transition-all duration-200 transform hover:translate-x-1 {{ request()->query('edit') ? 'bg-gray-100 font-semibold' : '' }}">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                            </svg>
                            Edit Profil
                        </a>

                        <a href="{{ route('transaksi.index') }}" 
                           class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-gray-50 rounded-lg transition-all duration-200 transform hover:translate-x-1">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                            </svg>
                            Pesanan Saya
                        </a>

                        <div class="border-t border-gray-200 my-2"></div>

                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" 
                                    class="w-full flex items-center gap-3 px-4 py-3 text-red-600 hover:bg-red-50 rounded-lg transition-all duration-200 transform hover:translate-x-1">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                </svg>
                                Logout
                            </button>
                        </form>
                    </nav>
                </div>
            </div>

            <!-- Main Content -->
            <div class="lg:col-span-2 animate-fade-in-right">
                @if(request()->query('edit'))
                    <!-- Edit Profile Form -->
                    <div class="bg-white rounded-lg shadow-md p-6 border border-gray-200 transform hover:shadow-xl transition-all duration-300">
                        <h2 class="text-2xl font-bold text-gray-800 mb-6">Edit Profil</h2>

                        <form action="{{ route('profil.update') }}" method="POST" id="profileForm">
                            @csrf
                            @method('PUT')

                            <!-- Nama -->
                            <div class="mb-4">
                                <label for="nama" class="block text-sm font-medium text-gray-700 mb-2">
                                    Nama Lengkap
                                </label>
                                <input type="text" 
                                       id="nama" 
                                       name="nama" 
                                       value="{{ old('nama', $pengguna->nama) }}"
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#502B1C] focus:border-transparent">
                            </div>

                            <!-- Email -->
                            <div class="mb-4">
                                <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                                    Email
                                </label>
                                <input type="text" 
                                       id="email" 
                                       name="email" 
                                       value="{{ old('email', $pengguna->email) }}"
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#502B1C] focus:border-transparent">
                            </div>

                            <!-- No HP -->
                            <div class="mb-4">
                                <label for="no_hp" class="block text-sm font-medium text-gray-700 mb-2">
                                    Nomor HP
                                </label>
                                <input type="text" 
                                       id="no_hp" 
                                       name="no_hp" 
                                       value="{{ old('no_hp', $pengguna->no_hp) }}"
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#502B1C] focus:border-transparent"
                                       placeholder="08xxxxxxxxxx">
                            </div>

                            <div class="border-t border-gray-200 my-6"></div>

                            <h3 class="text-lg font-semibold text-gray-800 mb-4">Ubah Password (Opsional)</h3>

                            <!-- Current Password -->
                            <div class="mb-4">
                                <label for="current_password" class="block text-sm font-medium text-gray-700 mb-2">
                                    Password Saat Ini
                                </label>
                                <div class="relative">
                                    <input type="password" 
                                           id="current_password" 
                                           name="current_password"
                                           class="w-full px-4 py-2 pr-12 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#502B1C] focus:border-transparent"
                                           placeholder="Kosongkan jika tidak ingin mengubah password">
                                    <button type="button" 
                                            id="toggleCurrentPassword"
                                            class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-600 hover:text-gray-800 focus:outline-none transition duration-200">
                                        <svg id="eyeIconCurrent" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                        <svg id="eyeSlashIconCurrent" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                                        </svg>
                                    </button>
                                </div>
                            </div>

                            <!-- New Password -->
                            <div class="mb-4">
                                <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                                    Password Baru
                                </label>
                                <div class="relative">
                                    <input type="password" 
                                           id="password" 
                                           name="password"
                                           class="w-full px-4 py-2 pr-12 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#502B1C] focus:border-transparent"
                                           placeholder="Minimal 8 karakter">
                                    <button type="button" 
                                            id="togglePassword"
                                            class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-600 hover:text-gray-800 focus:outline-none transition duration-200">
                                        <svg id="eyeIcon" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                        <svg id="eyeSlashIcon" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                                        </svg>
                                    </button>
                                </div>
                            </div>

                            <!-- Confirm Password -->
                            <div class="mb-6">
                                <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">
                                    Konfirmasi Password Baru
                                </label>
                                <div class="relative">
                                    <input type="password" 
                                           id="password_confirmation" 
                                           name="password_confirmation"
                                           class="w-full px-4 py-2 pr-12 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#502B1C] focus:border-transparent"
                                           placeholder="Ulangi password baru">
                                    <button type="button" 
                                            id="togglePasswordConfirmation"
                                            class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-600 hover:text-gray-800 focus:outline-none transition duration-200">
                                        <svg id="eyeIconConfirm" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                        <svg id="eyeSlashIconConfirm" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                                        </svg>
                                    </button>
                                </div>
                            </div>

                            <!-- Buttons -->
                            <div class="flex gap-3">
                                <button type="submit" 
                                        class="flex-1 bg-[#502B1C] text-white py-3 rounded-lg font-semibold hover:bg-[#3d2015] transition-all duration-300 transform hover:scale-105 active:scale-95 shadow-md hover:shadow-lg">
                                    Simpan Perubahan
                                </button>
                                <a href="{{ route('profil') }}" 
                                   class="flex-1 bg-gray-200 text-gray-800 py-3 rounded-lg font-semibold text-center hover:bg-gray-300 transition-all duration-300 transform hover:scale-105 active:scale-95">
                                    Batal
                                </a>
                            </div>
                        </form>
                    </div>
                @else
                    <!-- View Profile -->
                    <div class="bg-white rounded-lg shadow-md p-6 border border-gray-200 transform hover:shadow-xl transition-all duration-300">
                        <div class="flex justify-between items-center mb-6">
                            <h2 class="text-2xl font-bold text-gray-800">Informasi Profil</h2>
                            <a href="{{ route('profil') }}?edit=true" 
                               class="bg-[#502B1C] text-white px-6 py-2 rounded-lg font-semibold hover:bg-[#3d2015] transition-all duration-300 text-sm transform hover:scale-105 active:scale-95 shadow-md hover:shadow-lg">
                                Edit Profil
                            </a>
                        </div>

                        <div class="space-y-6">
                            <!-- Nama -->
                            <div>
                                <label class="text-sm font-medium text-gray-500">Nama Lengkap</label>
                                <p class="text-lg text-gray-800 font-medium">{{ $pengguna->nama }}</p>
                            </div>

                            <!-- Email -->
                            <div>
                                <label class="text-sm font-medium text-gray-500">Email</label>
                                <p class="text-lg text-gray-800">{{ $pengguna->email }}</p>
                            </div>

                            <!-- No HP -->
                            <div>
                                <label class="text-sm font-medium text-gray-500">Nomor HP</label>
                                <p class="text-lg text-gray-800">
                                    {{ $pengguna->no_hp ?? '-' }}
                                </p>
                            </div>

                            <!-- Role -->
                            <div>
                                <label class="text-sm font-medium text-gray-500">Status</label>
                                <p class="text-lg">
                                    @if($pengguna->role === 'admin')
                                        <span class="inline-block bg-purple-100 text-purple-800 px-3 py-1 rounded-full text-sm font-semibold">
                                            Administrator
                                        </span>
                                    @else
                                        <span class="inline-block bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm font-semibold">
                                            Customer
                                        </span>
                                    @endif
                                </p>
                            </div>

                            <!-- Member Since -->
                            <div>
                                <label class="text-sm font-medium text-gray-500">Bergabung Sejak</label>
                                <p class="text-lg text-gray-800">
                                    {{ $pengguna->created_at ? $pengguna->created_at->format('d F Y') : '-' }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Statistics -->
                    <div class="grid grid-cols-2 gap-4 mt-6">
                        <!-- Total Pesanan -->
                        <div class="bg-white rounded-lg shadow-md p-6 border border-gray-200 transform hover:scale-105 hover:shadow-xl transition-all duration-300 animate-fade-in-up" style="animation-delay: 0.1s">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm text-gray-500 mb-1">Total Pesanan</p>
                                    <p class="text-2xl font-bold text-gray-800">
                                        {{ $pengguna->transaksi()->count() }}
                                    </p>
                                </div>
                                <div class="bg-blue-100 p-3 rounded-full">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                                    </svg>
                                </div>
                            </div>
                        </div>

                        <!-- Total Belanja -->
                        <div class="bg-white rounded-lg shadow-md p-6 border border-gray-200 transform hover:scale-105 hover:shadow-xl transition-all duration-300 animate-fade-in-up" style="animation-delay: 0.2s">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm text-gray-500 mb-1">Total Belanja</p>
                                    <p class="text-xl font-bold text-gray-800">
                                        Rp{{ number_format($pengguna->transaksi()->sum('total_harga'), 0, ',', '.') }}
                                    </p>
                                </div>
                                <div class="bg-green-100 p-3 rounded-full">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<style>
@keyframes fadeInLeft {
    from {
        opacity: 0;
        transform: translateX(-30px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

@keyframes fadeInRight {
    from {
        opacity: 0;
        transform: translateX(30px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.animate-fade-in-left {
    animation: fadeInLeft 0.6s ease-out;
}

.animate-fade-in-right {
    animation: fadeInRight 0.6s ease-out;
}

.animate-fade-in-up {
    animation: fadeInUp 0.6s ease-out;
    animation-fill-mode: both;
}
</style>

<script>
// Toggle password visibility functions
function togglePasswordVisibility(inputId, eyeId, eyeSlashId) {
    const input = document.getElementById(inputId);
    const eyeIcon = document.getElementById(eyeId);
    const eyeSlashIcon = document.getElementById(eyeSlashId);
    
    if (input && eyeIcon && eyeSlashIcon) {
        const type = input.getAttribute('type') === 'password' ? 'text' : 'password';
        input.setAttribute('type', type);
        eyeIcon.classList.toggle('hidden');
        eyeSlashIcon.classList.toggle('hidden');
    }
}

// Toggle current password
const toggleCurrentPassword = document.getElementById('toggleCurrentPassword');
if (toggleCurrentPassword) {
    toggleCurrentPassword.addEventListener('click', function() {
        togglePasswordVisibility('current_password', 'eyeIconCurrent', 'eyeSlashIconCurrent');
    });
}

// Toggle new password
const togglePassword = document.getElementById('togglePassword');
if (togglePassword) {
    togglePassword.addEventListener('click', function() {
        togglePasswordVisibility('password', 'eyeIcon', 'eyeSlashIcon');
    });
}

// Toggle password confirmation
const togglePasswordConfirmation = document.getElementById('togglePasswordConfirmation');
if (togglePasswordConfirmation) {
    togglePasswordConfirmation.addEventListener('click', function() {
        togglePasswordVisibility('password_confirmation', 'eyeIconConfirm', 'eyeSlashIconConfirm');
    });
}

// Close success popup
function closeSuccessPopup() {
    const popup = document.getElementById('successPopup');
    if (popup) {
        popup.style.opacity = '0';
        setTimeout(() => popup.remove(), 300);
    }
}

// Close validation popup
function closeValidationPopup() {
    const popup = document.getElementById('validationPopup');
    if (popup) {
        popup.style.opacity = '0';
        setTimeout(() => popup.remove(), 300);
    }
}

// Auto close and event listeners
document.addEventListener('DOMContentLoaded', function() {
    const successPopup = document.getElementById('successPopup');
    const validationPopup = document.getElementById('validationPopup');
    
    // Auto close success popup after 5 seconds
    if (successPopup) {
        setTimeout(() => closeSuccessPopup(), 5000);
        
        successPopup.addEventListener('click', function(e) {
            if (e.target === this) {
                closeSuccessPopup();
            }
        });
    }
    
    // Auto close validation popup after 5 seconds
    if (validationPopup) {
        setTimeout(() => closeValidationPopup(), 5000);
        
        validationPopup.addEventListener('click', function(e) {
            if (e.target === this) {
                closeValidationPopup();
            }
        });
    }
    
    // Close with Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeSuccessPopup();
            closeValidationPopup();
        }
    });
});

document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('profileForm');
    const popup = document.getElementById('clientValidationPopup');
    const list = document.getElementById('clientValidationList');
    const closeBtn = document.getElementById('closeClientValidation');
    if (form && popup && list && closeBtn) {
        form.addEventListener('submit', function(e) {
            const current = document.getElementById('current_password').value.trim();
            const pass = document.getElementById('password').value.trim();
            const confirm = document.getElementById('password_confirmation').value.trim();
            const changeIntent = current || pass || confirm;
            const messages = [];
            if (changeIntent) {
                if (!current) messages.push('Password saat ini wajib diisi.');
                if (!pass) messages.push('Password baru wajib diisi.');
                if (pass && pass.length < 8) messages.push('Password baru minimal 8 karakter.');
                if (!confirm) messages.push('Konfirmasi password wajib diisi.');
                if (pass && confirm && pass !== confirm) messages.push('Konfirmasi password tidak cocok.');
            }
            if (messages.length > 0) {
                e.preventDefault();
                list.innerHTML = messages.map(function(m){return '<li>'+m+'</li>';}).join('');
                popup.classList.remove('hidden');
                popup.classList.add('flex');
            }
        });
        closeBtn.addEventListener('click', function() {
            popup.classList.remove('flex');
            popup.classList.add('hidden');
        });
        popup.addEventListener('click', function(e) {
            if (e.target === this) {
                popup.classList.remove('flex');
                popup.classList.add('hidden');
            }
        });
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                popup.classList.remove('flex');
                popup.classList.add('hidden');
            }
        });
    }
});
</script>
@endsection