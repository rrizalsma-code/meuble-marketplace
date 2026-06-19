@extends('layouts.app')

@section('title', 'Detail Pesanan - Sadam Art')

@section('content')
<div class="container mx-auto px-4 py-8 min-h-screen">
    <div class="max-w-4xl mx-auto">
        <div class="mb-6">
            <a href="{{ route('transaksi.index') }}" 
               class="text-[#502B1C] hover:text-[#3d2015] transition duration-200 flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Kembali ke Daftar Pesanan
            </a>
        </div>

        <h1 class="text-3xl font-bold text-gray-800 mb-8">Detail Pesanan</h1>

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

        <!-- Error Popup -->
        @if(session('error'))
            <div id="errorPopup" class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center">
                <div class="bg-white rounded-lg shadow-2xl p-6 max-w-md w-full mx-4 transform transition-all animate-fade-in-up">
                    <div class="text-center">
                        <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100 mb-4">
                            <svg class="h-6 w-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">Error</h3>
                        <p class="text-sm text-gray-600 mb-6">{{ session('error') }}</p>
                        <button onclick="closeErrorPopup()" 
                                class="w-full bg-red-600 text-white px-4 py-2 rounded-lg font-semibold hover:bg-red-700 transition duration-200">
                            Tutup
                        </button>
                    </div>
                </div>
            </div>
        @endif

        <!-- Cancel Order Confirmation Popup -->
        <div id="cancelPopup" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center">
            <div class="bg-white rounded-lg shadow-2xl p-6 max-w-md w-full mx-4 transform transition-all">
                <div class="text-center">
                    <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100 mb-4">
                        <svg class="h-6 w-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Batalkan Pesanan</h3>
                    <p class="text-sm text-gray-600 mb-6">Apakah Anda yakin ingin membatalkan pesanan ini?</p>
                    <div class="flex gap-3">
                        <button onclick="closeCancelPopup()" 
                                class="flex-1 bg-gray-200 text-gray-800 px-4 py-2 rounded-lg font-semibold hover:bg-gray-300 transition duration-200">
                            Tidak
                        </button>
                        <button onclick="confirmCancel()" 
                                class="flex-1 bg-red-600 text-white px-4 py-2 rounded-lg font-semibold hover:bg-red-700 transition duration-200">
                            Ya, Batalkan
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Transaction Info Card -->
        <div class="bg-white rounded-lg shadow-md p-6 border border-gray-200 mb-6 transform hover:shadow-xl transition-all duration-300">
            <div class="flex justify-between items-start mb-6">
                <div>
                    <h2 class="text-xl font-bold text-gray-800 mb-2">
                        Pesanan #{{ str_pad($transaksi->id_transaksi, 6, '0', STR_PAD_LEFT) }}
                    </h2>
                    <p class="text-sm text-gray-600">
                        Tanggal: {{ \Carbon\Carbon::parse($transaksi->tanggal_transaksi)->format('d M Y, H:i') }}
                    </p>
                </div>
                <div>
                    @if($transaksi->status_pembayaran === 'sudah_dibayar')
                        <span class="inline-flex items-center px-4 py-2 rounded-full text-sm font-semibold bg-green-100 text-green-800">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            Sudah Dibayar
                        </span>
                    @else
                        <span class="inline-flex items-center px-4 py-2 rounded-full text-sm font-semibold bg-yellow-100 text-yellow-800">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            Belum Dibayar
                        </span>
                    @endif
                </div>
            </div>

            <div class="border-t border-gray-200 pt-6">
                <div class="flex justify-between items-center mb-4">
                    <span class="text-lg font-semibold text-gray-800">Total Pembayaran</span>
                    <span class="text-2xl font-bold text-[#502B1C]">
                        Rp{{ number_format($transaksi->total_harga, 0, ',', '.') }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Order Items -->
        <div class="bg-white rounded-lg shadow-md p-6 border border-gray-200 mb-6 transform hover:shadow-xl transition-all duration-300">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Daftar Produk</h3>
            
            @if($transaksi->transaksiProduk && $transaksi->transaksiProduk->count() > 0)
                <div class="space-y-4">
                    @foreach($transaksi->transaksiProduk as $item)
                    <div class="flex items-start gap-4 p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition duration-200">
                        <!-- Product Image -->
                        <div class="flex-shrink-0 w-20 h-20 bg-gray-200 rounded-lg overflow-hidden">
                            @if($item->produk->url_gambar)
                                <img src="{{ asset($item->produk->url_gambar) }}" 
                                     alt="{{ $item->produk->nama_produk }}" 
                                     class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-gray-400 text-xs">
                                    No Image
                                </div>
                            @endif
                        </div>

                        <!-- Product Info -->
                        <div class="flex-grow">
                            <h4 class="font-semibold text-gray-800 mb-1">{{ $item->produk->nama_produk }}</h4>
                            <p class="text-sm text-gray-600 mb-2">
                                Kategori: {{ $item->produk->kategori->nama_kategori ?? '-' }}
                            </p>
                            <div class="flex justify-between items-center">
                                <span class="text-sm text-gray-600">
                                    {{ $item->jumlah }} x Rp{{ number_format($item->harga_satuan, 0, ',', '.') }}
                                </span>
                                <span class="font-semibold text-[#502B1C]">
                                    Rp{{ number_format($item->subtotal, 0, ',', '.') }}
                                </span>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            @else
                <p class="text-sm text-gray-600 text-center py-4">Tidak ada item produk</p>
            @endif
        </div>

        <!-- Payment Information -->
        <div class="bg-white rounded-lg shadow-md p-6 border border-gray-200 mb-6 transform hover:shadow-xl transition-all duration-300">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Informasi Pembayaran</h3>
            
            @if($transaksi->status_pembayaran === 'belum_dibayar')
                <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-4">
                    <div class="flex items-start">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-yellow-600 mr-3 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                        <div>
                            <p class="font-semibold text-yellow-800 mb-1">Menunggu Konfirmasi Pembayaran</p>
                            <p class="text-sm text-yellow-700">
                                Pesanan Anda sedang menunggu konfirmasi pembayaran dari admin. 
                                Silakan lakukan pembayaran dan tunggu admin untuk mengkonfirmasi.
                            </p>
                        </div>
                    </div>
                </div>
            @else
                <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-4">
                    <div class="flex items-start">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-green-600 mr-3 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <div>
                            <p class="font-semibold text-green-800 mb-1">Pembayaran Dikonfirmasi</p>
                            <p class="text-sm text-green-700">
                                Pembayaran Anda telah dikonfirmasi oleh admin. Pesanan Anda sedang diproses.
                            </p>
                        </div>
                    </div>
                </div>
            @endif

            <div class="space-y-3 text-sm">
                <div class="flex justify-between">
                    <span class="text-gray-600">Status:</span>
                    <span class="font-medium text-gray-800 capitalize">
                        {{ str_replace('_', ' ', $transaksi->status_pembayaran) }}
                    </span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Tanggal Transaksi:</span>
                    <span class="font-medium text-gray-800">
                        {{ \Carbon\Carbon::parse($transaksi->tanggal_transaksi)->format('d M Y, H:i') }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex gap-3">
            <a href="{{ route('transaksi.index') }}" 
               class="flex-1 bg-gray-200 text-gray-800 px-6 py-3 rounded-lg font-semibold text-center hover:bg-gray-300 transition-all duration-300 transform hover:scale-105 active:scale-95">
                Kembali ke Daftar Pesanan
            </a>
            
            @if($transaksi->status_pembayaran === 'belum_dibayar')
                <form id="cancelForm" action="{{ route('transaksi.cancel', $transaksi->id_transaksi) }}" 
                      method="POST" 
                      class="flex-1">
                    @csrf
                    @method('DELETE')
                    <button type="button" 
                            onclick="showCancelPopup()"
                            class="w-full bg-red-500 text-white px-6 py-3 rounded-lg font-semibold hover:bg-red-600 transition-all duration-300 transform hover:scale-105 active:scale-95">
                        Batalkan Pesanan
                    </button>
                </form>
            @endif
            
            <a href="{{ route('catalog') }}" 
               class="flex-1 bg-[#502B1C] text-white px-6 py-3 rounded-lg font-semibold text-center hover:bg-[#3d2015] transition-all duration-300 transform hover:scale-105 active:scale-95">
                Lanjut Belanja
            </a>
        </div>
    </div>
</div>

<style>
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.animate-fade-in-up {
    animation: fadeInUp 0.4s ease-out;
}
</style>

<script>
// Show cancel popup
function showCancelPopup() {
    document.getElementById('cancelPopup').classList.remove('hidden');
}

// Close cancel popup
function closeCancelPopup() {
    document.getElementById('cancelPopup').classList.add('hidden');
}

// Confirm cancel action
function confirmCancel() {
    document.getElementById('cancelForm').submit();
}

// Close success popup
function closeSuccessPopup() {
    const popup = document.getElementById('successPopup');
    if (popup) {
        popup.style.opacity = '0';
        setTimeout(() => popup.remove(), 300);
    }
}

// Close error popup
function closeErrorPopup() {
    const popup = document.getElementById('errorPopup');
    if (popup) {
        popup.style.opacity = '0';
        setTimeout(() => popup.remove(), 300);
    }
}

// Auto close and event listeners
document.addEventListener('DOMContentLoaded', function() {
    const successPopup = document.getElementById('successPopup');
    const errorPopup = document.getElementById('errorPopup');
    const cancelPopup = document.getElementById('cancelPopup');
    
    // Auto close success popup after 5 seconds
    if (successPopup) {
        setTimeout(() => closeSuccessPopup(), 5000);
        
        successPopup.addEventListener('click', function(e) {
            if (e.target === this) {
                closeSuccessPopup();
            }
        });
    }
    
    // Auto close error popup after 5 seconds
    if (errorPopup) {
        setTimeout(() => closeErrorPopup(), 5000);
        
        errorPopup.addEventListener('click', function(e) {
            if (e.target === this) {
                closeErrorPopup();
            }
        });
    }
    
    // Close cancel popup when clicking outside
    if (cancelPopup) {
        cancelPopup.addEventListener('click', function(e) {
            if (e.target === this) {
                closeCancelPopup();
            }
        });
    }
    
    // Close with Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeSuccessPopup();
            closeErrorPopup();
            closeCancelPopup();
        }
    });
});
</script>
@endsection