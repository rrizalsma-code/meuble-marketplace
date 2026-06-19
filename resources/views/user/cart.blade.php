@extends('layouts.app')

@section('title', 'Keranjang Belanja - Sadam Art')

@section('content')
<div class="container mx-auto px-4 py-8 min-h-screen">
    <h1 class="text-3xl font-bold text-gray-800 mb-8">Keranjang Belanja</h1>

    <!-- Custom Popup Confirmation -->
    <div id="confirmPopup" class="fixed inset-0 bg-black bg-opacity-50 z-50 items-center justify-center hidden">
        <div class="bg-white rounded-lg shadow-2xl p-6 max-w-md w-full mx-4 transform transition-all">
            <div class="text-center">
                <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100 mb-4">
                    <svg class="h-6 w-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                </div>
                <h3 class="text-lg font-semibold text-gray-900 mb-2">Konfirmasi Hapus</h3>
                <p class="text-sm text-gray-600 mb-6" id="confirmMessage">Apakah anda yakin ingin menghapus pesanan?</p>
                <div class="flex gap-3">
                    <button onclick="closePopup()" 
                            class="flex-1 bg-gray-200 text-gray-800 px-4 py-2 rounded-lg font-semibold hover:bg-gray-300 transition duration-200">
                        Batal
                    </button>
                    <button onclick="confirmAction()" 
                            class="flex-1 bg-red-600 text-white px-4 py-2 rounded-lg font-semibold hover:bg-red-700 transition duration-200">
                        Hapus
                    </button>
                </div>
            </div>
        </div>
    </div>

    @if(isset($items) && $items->count() > 0)
        <div class="space-y-4">
            @foreach($items as $item)
            <div class="bg-white rounded-lg shadow-md p-6 border border-gray-200 hover:shadow-xl transition-all duration-300 opacity-0 animate-[slideIn_0.5s_ease-out_forwards]" style="animation-delay: {{ $loop->index * 0.1 }}s">
                <div class="flex flex-col md:flex-row items-center gap-6">
                    <!-- Product Image -->
                    <div class="flex-shrink-0 w-32 h-32 bg-gray-100 rounded-lg overflow-hidden group">
                        @if($item->produk->url_gambar)
                            <img src="{{ asset($item->produk->url_gambar) }}" 
                                 alt="{{ $item->produk->nama_produk }}" 
                                 class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-300">
                        @else
                            <div class="w-full h-full flex items-center justify-center bg-gray-200">
                                <span class="text-gray-400 text-sm">No Image</span>
                            </div>
                        @endif
                    </div>

                    <!-- Product Info -->
                    <div class="flex-grow">
                        <h3 class="text-lg font-semibold text-gray-800 mb-1">
                            {{ $item->produk->nama_produk }}
                        </h3>
                        <p class="text-sm text-gray-600 mb-2">
                            Catalog {{ $item->produk->kategori->nama_kategori }}
                        </p>
                        <p class="text-xl font-bold text-[#502B1C]">
                            Rp{{ number_format($item->produk->harga, 0, ',', '.') }}
                        </p>
                    </div>

                    <!-- Quantity Controls -->
                    <div class="flex items-center gap-3">
                        @if($item->jumlah > 1)
                            <!-- Decrease quantity (normal) -->
                            <form action="{{ route('cart.update', $item->id) }}" method="POST" class="inline">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="jumlah" value="{{ $item->jumlah - 1 }}">
                                <button type="submit" 
                                        class="w-8 h-8 flex items-center justify-center border-2 border-gray-300 rounded-full hover:bg-gray-100 transition-all duration-200 transform hover:scale-110 active:scale-95">
                                    <span class="text-gray-600 font-bold">−</span>
                                </button>
                            </form>
                        @else
                            <!-- Decrease quantity (will delete if confirmed) -->
                            <form action="{{ route('cart.remove', $item->id) }}" method="POST" class="inline" id="deleteForm{{ $item->id }}">
                                @csrf
                                @method('DELETE')
                                <button type="button" 
                                        onclick="showDeletePopup({{ $item->id }})"
                                        class="w-8 h-8 flex items-center justify-center border-2 border-gray-300 rounded-full hover:bg-gray-100 transition-all duration-200 transform hover:scale-110 active:scale-95">
                                    <span class="text-gray-600 font-bold">−</span>
                                </button>
                            </form>
                        @endif

                        <span class="text-lg font-semibold text-gray-800 w-12 text-center">
                            {{ $item->jumlah }}
                        </span>

                        <form action="{{ route('cart.update', $item->id) }}" method="POST" class="inline">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="jumlah" value="{{ $item->jumlah + 1 }}">
                            <button type="submit" 
                                    {{ $item->jumlah >= $item->produk->stok ? 'disabled' : '' }}
                                    class="w-8 h-8 flex items-center justify-center border-2 border-gray-300 rounded-full hover:bg-gray-100 transition-all duration-200 transform hover:scale-110 active:scale-95 {{ $item->jumlah >= $item->produk->stok ? 'opacity-50 cursor-not-allowed' : '' }}">
                                <span class="text-gray-600 font-bold">+</span>
                            </button>
                        </form>
                    </div>

                    <!-- Subtotal & Actions -->
                    <div class="flex flex-col items-end gap-3">
                        <p class="text-lg font-bold text-gray-800">
                            Rp{{ number_format($item->subtotal, 0, ',', '.') }}
                        </p>

                        <!-- Checkout Button -->
                        <a href="{{ route('checkout') }}" 
                           class="bg-[#502B1C] text-white px-6 py-2 rounded-lg font-semibold hover:bg-[#3d2015] transition-all duration-300 shadow-md transform hover:scale-105 active:scale-95">
                            Check Out
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Cart Summary -->
        <div class="mt-8 bg-white rounded-lg shadow-md p-6 border border-gray-200 hover:shadow-xl transition-all duration-300 opacity-0 animate-[fadeInUp_0.6s_ease-out_forwards]">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-xl font-semibold text-gray-800">Ringkasan Belanja</h3>
            </div>

            <div class="space-y-3 border-t border-gray-200 pt-4">
                <div class="flex justify-between text-xl font-bold text-gray-800">
                    <span>Total ({{ $items->count() }} produk)</span>
                    <span class="text-[#502B1C]">Rp{{ number_format($total, 0, ',', '.') }}</span>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="mt-6 flex flex-col sm:flex-row gap-3">
                <a href="{{ route('catalog') }}" 
                   class="flex-1 bg-gray-200 text-gray-800 px-6 py-3 rounded-lg font-semibold text-center hover:bg-gray-300 transition-all duration-300 transform hover:scale-105 active:scale-95">
                    Lanjut Belanja
                </a>
                <a href="{{ route('checkout') }}" 
                   class="flex-1 bg-[#502B1C] text-white px-6 py-3 rounded-lg font-semibold text-center hover:bg-[#3d2015] transition-all duration-300 shadow-md transform hover:scale-105 active:scale-95 hover:shadow-xl">
                    Checkout Semua
                </a>
            </div>

            <!-- Clear Cart -->
            <div class="mt-4 text-center">
                <form action="{{ route('cart.clear') }}" method="POST" class="inline" id="clearCartForm">
                    @csrf
                    @method('DELETE')
                    <button type="button" 
                            onclick="showClearCartPopup()"
                            class="text-red-600 hover:text-red-800 text-sm font-medium transition duration-200">
                        Kosongkan Keranjang
                    </button>
                </form>
            </div>
        </div>

    @else
        <!-- Empty Cart -->
        <div class="bg-white rounded-lg shadow-md p-12 text-center opacity-0 animate-[fadeIn_0.8s_ease-out_forwards]">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-24 w-24 mx-auto mb-4 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
            </svg>
            <h2 class="text-2xl font-bold text-gray-800 mb-2">Keranjang Belanja Kosong</h2>
            <p class="text-gray-600 mb-6">Anda belum menambahkan produk ke keranjang</p>
            <a href="{{ route('catalog') }}" 
               class="inline-block bg-[#502B1C] text-white px-8 py-3 rounded-lg font-semibold hover:bg-[#3d2015] transition-all duration-300 shadow-md transform hover:scale-110 active:scale-95 hover:shadow-xl">
                Mulai Belanja
            </a>
        </div>
    @endif
</div>

<style>
/* Custom Keyframe Animations */
@keyframes slideIn {
    from {
        opacity: 0;
        transform: translateX(-30px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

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

@keyframes fadeIn {
    from {
        opacity: 0;
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
</style>

<script>
    let currentFormId = null;
    let currentAction = null;

    function showDeletePopup(itemId) {
        currentFormId = 'deleteForm' + itemId;
        currentAction = 'delete';
        document.getElementById('confirmMessage').textContent = 'Apakah anda yakin ingin menghapus pesanan?';
        const popup = document.getElementById('confirmPopup');
        popup.classList.remove('hidden');
        popup.classList.add('flex');
    }

    function showClearCartPopup() {
        currentFormId = 'clearCartForm';
        currentAction = 'clear';
        document.getElementById('confirmMessage').textContent = 'Kosongkan semua keranjang?';
        const popup = document.getElementById('confirmPopup');
        popup.classList.remove('hidden');
        popup.classList.add('flex');
    }

    function closePopup() {
        const popup = document.getElementById('confirmPopup');
        popup.classList.remove('flex');
        popup.classList.add('hidden');
        currentFormId = null;
        currentAction = null;
    }

    function confirmAction() {
        if (currentFormId) {
            document.getElementById(currentFormId).submit();
        }
        closePopup();
    }

    // Close popup when clicking outside
    document.getElementById('confirmPopup').addEventListener('click', function(e) {
        if (e.target === this) {
            closePopup();
        }
    });

    // Close popup with Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closePopup();
        }
    });
</script>
@endsection