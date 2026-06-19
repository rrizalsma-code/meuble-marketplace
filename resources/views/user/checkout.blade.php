@extends('layouts.app')

@section('title', 'Checkout - Sadam Art')

@section('content')
<div class="container mx-auto px-4 py-8 max-w-2xl">
    <h1 class="text-3xl font-bold text-gray-800 mb-8">Checkout</h1>

    <!-- Custom Error Popup -->
    <div id="errorPopup" class="fixed inset-0 bg-black bg-opacity-50 z-50 items-center justify-center hidden">
        <div class="bg-white rounded-lg shadow-2xl p-6 max-w-md w-full mx-4 transform transition-all">
            <div class="text-center">
                <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100 mb-4">
                    <svg class="h-6 w-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <h3 class="text-lg font-semibold text-gray-900 mb-2">Peringatan</h3>
                <p class="text-sm text-gray-600 mb-6" id="errorMessage"></p>
                <button onclick="closeErrorPopup()" 
                        class="w-full bg-red-600 text-white px-4 py-2 rounded-lg font-semibold hover:bg-red-700 transition duration-200">
                    Tutup
                </button>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Order Items -->
    <div class="space-y-4 mb-8">
        @foreach($items as $item)
        <div class="bg-white rounded-lg shadow-md p-4 border border-gray-200 transform hover:shadow-xl transition-all duration-300 animate-fade-in-up" style="animation-delay: {{ $loop->index * 0.1 }}s">
            <div class="flex gap-4 items-center">
                <!-- Product Image -->
                <div class="flex-shrink-0 w-24 h-24 bg-gray-100 rounded-lg overflow-hidden group">
                    @if($item->produk->url_gambar)
                        <img src="{{ asset($item->produk->url_gambar) }}" 
                             alt="{{ $item->produk->nama_produk }}" 
                             class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-300">
                    @else
                        <div class="w-full h-full flex items-center justify-center bg-gray-200">
                            <span class="text-gray-400 text-xs">No Image</span>
                        </div>
                    @endif
                </div>

                <!-- Product Info -->
                <div class="flex-grow">
                    <h3 class="font-semibold text-gray-800 mb-1">{{ $item->produk->nama_produk }}</h3>
                    <p class="text-sm text-gray-600">Catalog {{ $item->produk->kategori->nama_kategori }}</p>
                    <p class="text-sm text-gray-600">Jumlah: {{ $item->jumlah }}</p>
                    <p class="text-lg font-bold text-gray-800">
                        Rp{{ number_format($item->produk->harga, 0, ',', '.') }}
                    </p>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Order Form -->
    <div class="bg-white rounded-lg shadow-md p-6 border border-gray-200 mb-8 transform hover:shadow-xl transition-all duration-300 animate-fade-in-up">
        <h2 class="text-xl font-bold text-gray-800 mb-6">Ringkasan Pesanan</h2>
        
        <form id="checkoutForm" action="{{ route('transaksi.store') }}" method="POST">
            @csrf
            <div class="space-y-4">
                <!-- Nama Lengkap -->
                <div>
                    <label for="nama" class="block text-sm font-medium text-gray-700 mb-2">
                        Nama Lengkap
                    </label>
                    <input type="text" 
                           id="nama" 
                           name="nama" 
                           value="{{ $pengguna->nama }}"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#502B1C] focus:border-transparent"
                           placeholder="Masukkan Nama Anda">
                </div>

                <!-- Nomor Telepon -->
                <div>
                    <label for="no_hp" class="block text-sm font-medium text-gray-700 mb-2">
                        Nomor Telepon
                    </label>
                    <input type="text" 
                           id="no_hp" 
                           name="no_hp" 
                           value="{{ $pengguna->no_hp ?? '' }}"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#502B1C] focus:border-transparent"
                           placeholder="08xx xxxx xxxx">
                </div>

                <!-- Alamat Pengiriman -->
                <div>
                    <label for="alamat" class="block text-sm font-medium text-gray-700 mb-2">
                        Alamat Pengiriman
                    </label>
                    <textarea id="alamat" 
                              name="alamat" 
                              rows="3"
                              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#502B1C] focus:border-transparent"
                              placeholder="Alamat Lengkap Untuk Pengiriman"></textarea>
                </div>

                <!-- Catatan -->
                <div>
                    <label for="catatan" class="block text-sm font-medium text-gray-700 mb-2">
                        Catatan (Optional)
                    </label>
                    <textarea id="catatan" 
                              name="catatan" 
                              rows="2"
                              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#502B1C] focus:border-transparent"
                              placeholder="Catatan Tambahan untuk Pesanan Anda"></textarea>
                </div>
            </div>
        </form>

        <!-- Price Summary -->
        <div class="mt-6 pt-6 border-t border-gray-200">
            <div class="space-y-2 mb-4">
                <div class="flex justify-between text-xl font-bold text-gray-800 pt-2">
                    <span>TOTAL</span>
                    <span class="text-[#502B1C]">Rp{{ number_format($total, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Action Button - Combined WhatsApp & Order Confirmation -->
    <button type="button" 
            id="confirmOrderBtn"
            class="w-full bg-[#502B1C] text-white py-4 rounded-lg font-semibold text-lg hover:bg-[#3d2015] transition-all duration-300 shadow-lg flex items-center justify-center gap-3 transform hover:scale-105 active:scale-95 hover:shadow-xl"
            onclick="confirmAndOrderViaWhatsApp(event)">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24">
            <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/>
        </svg>
        Konfirmasi Pesanan & Kirim ke WhatsApp
    </button>

    <!-- Back to Cart -->
    <a href="{{ route('cart') }}" 
       class="block text-center mt-4 text-gray-600 hover:text-gray-800 transition-all duration-200 transform hover:translate-x-2">
        ← Kembali ke Keranjang
    </a>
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
    animation: fadeInUp 0.6s ease-out;
    animation-fill-mode: both;
}
</style>

<script>
// Show error popup
function showErrorPopup(message) {
    document.getElementById('errorMessage').textContent = message;
    const popup = document.getElementById('errorPopup');
    popup.classList.remove('hidden');
    popup.classList.add('flex');
}

// Close error popup
function closeErrorPopup() {
    const popup = document.getElementById('errorPopup');
    popup.classList.remove('flex');
    popup.classList.add('hidden');
}

// Close popup when clicking outside
document.getElementById('errorPopup').addEventListener('click', function(e) {
    if (e.target === this) {
        closeErrorPopup();
    }
});

// Close popup with Escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeErrorPopup();
    }
});

// Prevent form default submission (we handle it via AJAX)
document.getElementById('checkoutForm').addEventListener('submit', function(e) {
    e.preventDefault();
    confirmAndOrderViaWhatsApp();
});

// Quantity controls removed on checkout

// Combined function: Save order to database and open WhatsApp
function confirmAndOrderViaWhatsApp(event) {
    // Validate form
    const nama = document.getElementById('nama').value.trim();
    const no_hp = document.getElementById('no_hp').value.trim();
    const alamat = document.getElementById('alamat').value.trim();
    const catatan = document.getElementById('catatan').value.trim();

    if (!nama) {
        showErrorPopup('Nama lengkap tidak boleh kosong!');
        document.getElementById('nama').focus();
        return;
    }

    if (!no_hp) {
        showErrorPopup('Nomor telepon tidak boleh kosong!');
        document.getElementById('no_hp').focus();
        return;
    }

    // Validate phone number format
    const phoneRegex = /^(\+62|62|0)[0-9]{9,12}$/;
    if (!phoneRegex.test(no_hp)) {
        showErrorPopup('Format nomor telepon tidak valid! Gunakan format: 08xxxxxxxxxx');
        document.getElementById('no_hp').focus();
        return;
    }

    if (!alamat) {
        showErrorPopup('Alamat pengiriman tidak boleh kosong!');
        document.getElementById('alamat').focus();
        return;
    }

    // Disable button to prevent double submission
    const button = document.getElementById('confirmOrderBtn');
    button.disabled = true;
    button.style.opacity = '0.7';
    button.style.cursor = 'not-allowed';
    
    // Show overlay loader
    if (typeof showLoader === 'function') {
        showLoader();
    }

    // Get order details
    const items = @json($items);
    const total = {{ $total }};

    // Build WhatsApp message
    let message = `*PESANAN BARU - SADAM ART*\n\n`;
    message += `*Nama:* ${nama}\n`;
    message += `*No. HP:* ${no_hp}\n`;
    message += `*Alamat:* ${alamat}\n`;
    if (catatan) {
        message += `*Catatan:* ${catatan}\n`;
    }
    message += `\n*DETAIL PESANAN:*\n`;
    
    items.forEach((item, index) => {
        message += `\n${index + 1}. ${item.produk.nama_produk}\n`;
        message += `   Kategori: ${item.produk.kategori.nama_kategori}\n`;
        message += `   Harga: Rp${item.produk.harga.toLocaleString('id-ID')}\n`;
        message += `   Jumlah: ${item.jumlah}\n`;
        message += `   Subtotal: Rp${item.subtotal.toLocaleString('id-ID')}\n`;
    });

    message += `\n*RINGKASAN:*\n`;
    message += `*TOTAL: Rp${total.toLocaleString('id-ID')}*\n`;

    // Encode message for URL
    const encodedMessage = encodeURIComponent(message);
    
    // WhatsApp number
    const waNumber = '+6289518393829';
    
    // First, save order to database
    fetch('{{ route("transaksi.store") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        },
        body: JSON.stringify({
            nama: nama,
            no_hp: no_hp,
            alamat: alamat,
            catatan: catatan
        })
    })
    .then(response => {
        if (!response.ok) {
            return response.json().then(data => {
                throw new Error(data.message || 'Gagal menyimpan pesanan');
            });
        }
        return response.json();
    })
    .then(data => {
        // Check if order was saved successfully
        if (!data.success) {
            throw new Error(data.message || 'Gagal menyimpan pesanan');
        }
        
        // Order saved successfully, now open WhatsApp
        window.open(`https://wa.me/${waNumber}?text=${encodedMessage}`, '_blank');
        
        // Redirect to transaction detail page after a short delay
        setTimeout(() => {
            if (data.transaksi_id) {
                window.location.href = '{{ route("transaksi.show", ":id") }}'.replace(':id', data.transaksi_id);
            } else {
                window.location.href = '{{ route("transaksi.index") }}';
            }
        }, 1000);
    })
    .catch(error => {
        console.error('Error:', error);
        const errorMessage = error.message || 'Terjadi kesalahan saat menyimpan pesanan. Silakan coba lagi.';
        showErrorPopup(errorMessage);
        button.disabled = false;
        button.style.opacity = '1';
        button.style.cursor = 'pointer';
        
        // Hide overlay loader
        if (typeof hideLoader === 'function') {
            hideLoader();
        }
    });
}
</script>
@endsection