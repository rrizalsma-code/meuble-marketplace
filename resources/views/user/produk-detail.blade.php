@extends('layouts.app')

@section('title', $produk->nama_produk . ' - Sadam Art')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Breadcrumb -->
    <nav class="mb-8">
        <ol class="flex items-center space-x-2 text-sm text-gray-600">
            <li><a href="{{ route('home') }}" class="hover:text-[#502B1C]">Home</a></li>
            <li>/</li>
            <li><a href="{{ route('catalog') }}" class="hover:text-[#502B1C]">Catalog</a></li>
            <li>/</li>
            <li><a href="{{ route('produk.by.kategori', $produk->id_kategori) }}" class="hover:text-[#502B1C]">{{ $produk->kategori->nama_kategori }}</a></li>
            <li>/</li>
            <li class="text-gray-800 font-medium">{{ $produk->nama_produk }}</li>
        </ol>
    </nav>

    <!-- Success Message with Cart Link -->
    @if(session('success') && session('show_cart_link'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6 flex items-center justify-between">
            <div class="flex items-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                <span>{{ session('success') }}</span>
            </div>
            <a href="{{ route('cart') }}" 
               class="ml-4 bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition duration-300 text-sm font-semibold">
                Cek ke Keranjang →
            </a>
        </div>
    @elseif(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6">
            {{ session('success') }}
        </div>
    @endif

    <!-- Error Message -->
    @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6">
            {{ session('error') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Product Image -->
        <div class="bg-gray-100 rounded-lg overflow-hidden group animate-fade-in-left">
            @if($produk->url_gambar)
                <img src="{{ asset($produk->url_gambar) }}" 
                     alt="{{ $produk->nama_produk }}" 
                     class="w-full h-96 object-contain transform group-hover:scale-105 transition-transform duration-500">
            @else
                <div class="w-full h-96 flex items-center justify-center bg-gray-300">
                    <span class="text-gray-500 text-lg">No Image Available</span>
                </div>
            @endif
        </div>

        <!-- Product Details -->
        <div class="animate-fade-in-right">
            <h1 class="text-3xl font-bold text-gray-800 mb-4 transform hover:scale-105 transition-transform duration-300">{{ $produk->nama_produk }}</h1>
            
            <div class="mb-4">
                <span class="inline-block bg-[#CDC6BF] text-gray-800 px-3 py-1 rounded-full text-sm">
                    {{ $produk->kategori->nama_kategori }}
                </span>
            </div>

            <div class="mb-6">
                <p class="text-3xl font-bold text-[#502B1C]">
                    Rp{{ number_format($produk->harga, 0, ',', '.') }}
                </p>
            </div>

            <!-- Stock Info -->
            <div class="mb-6">
                @if($produk->stok > 0)
                    <p class="text-green-600 font-medium">
                        <span class="inline-block w-2 h-2 bg-green-600 rounded-full mr-2"></span>
                        Stok Tersedia: {{ $produk->stok }} unit
                    </p>
                @else
                    <p class="text-red-600 font-medium">
                        <span class="inline-block w-2 h-2 bg-red-600 rounded-full mr-2"></span>
                        Stok Habis
                    </p>
                @endif
            </div>

            <!-- Description -->
            @if($produk->deskripsi)
            <div class="mb-6">
                <h2 class="text-xl font-semibold text-gray-800 mb-3">Deskripsi Produk</h2>
                <p class="text-gray-700 leading-relaxed">{{ $produk->deskripsi }}</p>
            </div>
            @endif

            <!-- Add to Cart Form -->
            @if(session()->has('id_pengguna') && !isAdmin())
                @if($produk->stok > 0)
                <form action="{{ route('cart.add') }}" method="POST" class="mb-6">
                    @csrf
                    <input type="hidden" name="id_produk" value="{{ $produk->id_produk }}">
                    
                    <div class="flex items-center gap-4 mb-4">
                        <label for="jumlah" class="text-gray-700 font-medium">Jumlah:</label>
                        <input type="number" 
                               name="jumlah" 
                               id="jumlah" 
                               value="1" 
                               min="1" 
                               max="{{ $produk->stok }}" 
                               class="w-20 px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-[#502B1C]">
                    </div>

                    <button type="submit" 
                            class="w-full bg-[#502B1C] text-white py-3 rounded-lg font-semibold text-lg hover:bg-[#3d2015] transition-all duration-300 shadow-md transform hover:scale-105 active:scale-95 hover:shadow-xl">
                        Tambah ke Keranjang
                    </button>
                </form>
                @else
                <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-6">
                    <p class="text-red-600 font-medium">Produk ini sedang tidak tersedia</p>
                </div>
                @endif
            @elseif(isAdmin())
                <div class="bg-gray-50 border border-gray-200 rounded-lg p-6 mb-6">
                    <p class="text-gray-700 font-medium">Admin tidak dapat melakukan pembelian</p>
                </div>
            @else
                <div class="bg-gray-50 border border-gray-200 rounded-lg p-6 mb-6">
                    <p class="text-gray-700 mb-4">Silakan login untuk membeli produk ini</p>
                    <a href="{{ route('login') }}" 
                       class="inline-block bg-[#502B1C] text-white px-8 py-3 rounded-lg font-semibold hover:bg-[#3d2015] transition duration-300">
                        Login Sekarang
                    </a>
                </div>
            @endif

            <!-- Back to Catalog -->
            <a href="{{ route('catalog') }}" 
               class="inline-flex items-center text-gray-600 hover:text-[#502B1C] transition duration-200">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd" />
                </svg>
                Kembali ke Catalog
            </a>
        </div>
    </div>

    <!-- Related Products -->
    <div class="mt-16">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Produk Terkait</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @php
                $relatedProducts = \App\Models\Produk::where('id_kategori', $produk->id_kategori)
                    ->where('id_produk', '!=', $produk->id_produk)
                    ->limit(4)
                    ->get();
            @endphp

            @foreach($relatedProducts as $related)
            <div class="product-card bg-white rounded-lg shadow-md overflow-hidden">
                <a href="{{ route('produk.show', $related->id_produk) }}">
                    <div class="relative h-48 bg-gray-200 overflow-hidden">
                        @if($related->url_gambar)
                            <img src="{{ asset($related->url_gambar) }}" 
                                 alt="{{ $related->nama_produk }}" 
                                 class="w-full h-full object-cover hover:scale-110 transition duration-300">
                        @else
                            <div class="w-full h-full flex items-center justify-center bg-gray-300">
                                <span class="text-gray-500">No Image</span>
                            </div>
                        @endif
                    </div>

                    <div class="p-4">
                        <h3 class="font-semibold text-gray-800 mb-2 line-clamp-2 h-12">
                            {{ $related->nama_produk }}
                        </h3>
                        <p class="text-lg font-bold text-[#502B1C]">
                            Rp{{ number_format($related->harga, 0, ',', '.') }}
                        </p>
                    </div>
                </a>

                <!-- Add to Cart Button for Related Products -->
                @if(session()->has('id_pengguna') && !isAdmin())
                    @if($related->stok > 0)
                    <div class="px-4 pb-4">
                        <form action="{{ route('cart.add') }}" method="POST">
                            @csrf
                            <input type="hidden" name="id_produk" value="{{ $related->id_produk }}">
                            <input type="hidden" name="jumlah" value="1">
                            <button type="submit" 
                                    class="w-full bg-[#502B1C] text-white py-2 rounded-md hover:bg-[#3d2015] transition duration-300 text-sm font-medium">
                                Tambah ke Keranjang
                            </button>
                        </form>
                    </div>
                    @endif
                @elseif(!isAdmin())
                    <div class="px-4 pb-4">
                        <a href="{{ route('login') }}" 
                           class="block w-full bg-gray-400 text-white py-2 rounded-md text-center text-sm font-medium hover:bg-gray-500 transition duration-300">
                            Login untuk Membeli
                        </a>
                    </div>
                @endif
            </div>
            @endforeach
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

.animate-fade-in-left {
    animation: fadeInLeft 0.8s ease-out;
}

.animate-fade-in-right {
    animation: fadeInRight 0.8s ease-out;
}

.product-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.product-card:hover {
    transform: translateY(-5px) scale(1.02);
    box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
}

.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>
@endsection