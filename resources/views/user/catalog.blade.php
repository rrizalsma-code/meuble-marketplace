@extends('layouts.app')

@section('title', 'Catalog - Sadam Art')

@section('content')
<div class="container mx-auto px-4 py-8">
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
    
    <!-- Logo Section -->
    <div class="text-center mb-8">
        <div class="inline-block">
            <div class="w-48 h-48 mx-auto mb-2 flex items-center justify-center">
                <img src="{{ asset('images/logo.png') }}" alt="Sadam Art Logo" class="w-48 h-48 object-contain">
            </div>
        </div>
    </div>

    <!-- Filter Categories & Sorting -->
    <div class="mb-8">
        <!-- Sorting Options -->
        <div class="flex flex-wrap justify-center gap-3 mb-4">
            <a href="{{ isset($selectedKategori) ? route('produk.by.kategori', ['id' => $selectedKategori->id_kategori, 'sort' => 'terbaru']) : route('catalog', ['sort' => 'terbaru']) }}" 
               class="px-6 py-2 rounded-full text-sm font-medium transition-all duration-300 border {{ (!isset($sort) || $sort == 'terbaru') ? 'bg-[#502B1C] text-white border-[#502B1C] shadow-lg' : 'bg-white text-gray-600 border-gray-200 hover:bg-gray-50 hover:border-gray-300' }}">
                Terbaru
            </a>
            <a href="{{ isset($selectedKategori) ? route('produk.by.kategori', ['id' => $selectedKategori->id_kategori, 'sort' => 'termurah']) : route('catalog', ['sort' => 'termurah']) }}" 
               class="px-6 py-2 rounded-full text-sm font-medium transition-all duration-300 border {{ isset($sort) && $sort == 'termurah' ? 'bg-[#502B1C] text-white border-[#502B1C] shadow-lg' : 'bg-white text-gray-600 border-gray-200 hover:bg-gray-50 hover:border-gray-300' }}">
                Termurah
            </a>
            <a href="{{ isset($selectedKategori) ? route('produk.by.kategori', ['id' => $selectedKategori->id_kategori, 'sort' => 'terlaris']) : route('catalog', ['sort' => 'terlaris']) }}" 
               class="px-6 py-2 rounded-full text-sm font-medium transition-all duration-300 border {{ isset($sort) && $sort == 'terlaris' ? 'bg-[#502B1C] text-white border-[#502B1C] shadow-lg' : 'bg-white text-gray-600 border-gray-200 hover:bg-gray-50 hover:border-gray-300' }}">
                Terlaris
            </a>
            <a href="{{ isset($selectedKategori) ? route('produk.by.kategori', ['id' => $selectedKategori->id_kategori, 'sort' => 'termahal']) : route('catalog', ['sort' => 'termahal']) }}" 
               class="px-6 py-2 rounded-full text-sm font-medium transition-all duration-300 border {{ isset($sort) && $sort == 'termahal' ? 'bg-[#502B1C] text-white border-[#502B1C] shadow-lg' : 'bg-white text-gray-600 border-gray-200 hover:bg-gray-50 hover:border-gray-300' }}">
                Termahal
            </a>
        </div>
        
        <!-- Category Filters -->
        <div class="flex flex-wrap justify-center gap-3">
            <a href="{{ route('catalog', isset($sort) ? ['sort' => $sort] : []) }}" 
               class="px-6 py-2 rounded-full text-sm font-medium transition-all duration-300 border {{ !isset($selectedKategori) ? 'bg-[#502B1C] text-white border-[#502B1C] shadow-lg' : 'bg-white text-gray-600 border-gray-200 hover:bg-gray-50 hover:border-gray-300' }}">
                Semua Kategori
            </a>
            
            @foreach($kategori as $kat)
            <a href="{{ route('produk.by.kategori', ['id' => $kat->id_kategori, 'sort' => isset($sort) ? $sort : 'terbaru']) }}" 
               class="px-6 py-2 rounded-full text-sm font-medium transition-all duration-300 border {{ isset($selectedKategori) && $selectedKategori->id_kategori == $kat->id_kategori ? 'bg-[#502B1C] text-white border-[#502B1C] shadow-lg' : 'bg-white text-gray-600 border-gray-200 hover:bg-gray-50 hover:border-gray-300' }}">
                {{ $kat->nama_kategori }}
            </a>
            @endforeach
        </div>
    </div>

    <!-- Products Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6 mb-8">
        @forelse($produk as $item)
        <div class="bg-white rounded-lg overflow-hidden shadow-md hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2">
            <a href="{{ route('produk.show', $item->id_produk) }}">
                <!-- Product Image -->
                <div class="bg-gray-200 h-48 flex items-center justify-center overflow-hidden relative group">
                    @if($item->url_gambar)
                        <img src="{{ asset($item->url_gambar) }}" 
                             alt="{{ $item->nama_produk }}" 
                             class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-500">
                        <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-10 transition-all duration-300"></div>
                    @else
                        <div class="text-gray-400 text-center p-4">
                            <svg class="w-16 h-16 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            <span class="text-sm">No Image</span>
                        </div>
                    @endif
                </div>

                <!-- Product Info -->
                <div class="p-4">
                    <h3 class="text-sm font-semibold text-gray-800 mb-1 line-clamp-2">
                        {{ $item->nama_produk }}
                    </h3>
                    <p class="text-xs text-gray-500 mb-2">
                        Catalog {{ $item->kategori->nama_kategori }}
                    </p>
                    <p class="text-lg font-bold text-[#502B1C]">
                        Rp{{ number_format($item->harga, 0, ',', '.') }}
                    </p>
                    
                    @if($item->stok > 0)
                        <p class="text-xs text-green-600 mt-1">Stok: {{ $item->stok }}</p>
                    @else
                        <p class="text-xs text-red-600 mt-1">Stok Habis</p>
                    @endif
                </div>
            </a>

            <!-- Add to Cart Button -->
            @if(session()->has('id_pengguna') && !isAdmin())
                @if($item->stok > 0)
                <div class="px-4 pb-4">
                    <form action="{{ route('cart.add') }}" method="POST">
                        @csrf
                        <input type="hidden" name="id_produk" value="{{ $item->id_produk }}">
                        <input type="hidden" name="jumlah" value="1">
                        <button type="submit" 
                                class="w-full bg-[#502B1C] text-white py-2 rounded-md hover:bg-[#3d2015] transition-all duration-300 text-sm font-medium transform hover:scale-105 active:scale-95 shadow-md hover:shadow-lg">
                            Tambah ke Keranjang
                        </button>
                    </form>
                </div>
                @else
                <div class="px-4 pb-4">
                    <button disabled 
                            class="w-full bg-gray-300 text-gray-500 py-2 rounded-md text-sm font-medium cursor-not-allowed">
                        Stok Habis
                    </button>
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
        @empty
        <div class="col-span-full text-center py-12">
            <svg class="w-24 h-24 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
            </svg>
            <p class="text-gray-500 text-lg">Tidak ada produk tersedia</p>
        </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($produk->hasPages())
    <div class="flex justify-center items-center gap-2 mt-8 mb-8 flex-wrap">
        <!-- Previous Button -->
        @if($produk->onFirstPage())
            <span class="flex items-center justify-center w-10 h-10 rounded-full border-2 border-gray-200 bg-gray-50 text-gray-400 opacity-50 cursor-not-allowed">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
            </span>
        @else
            <a href="{{ $produk->previousPageUrl() }}" class="flex items-center justify-center w-10 h-10 rounded-full border-2 border-gray-200 bg-white text-gray-600 hover:bg-gray-50 hover:border-gray-300 hover:scale-110 hover:shadow-md transition-all duration-300">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
            </a>
        @endif

        <!-- Page Numbers -->
        @php
            $currentPage = $produk->currentPage();
            $lastPage = $produk->lastPage();
            $startPage = max(1, $currentPage - 2);
            $endPage = min($lastPage, $currentPage + 2);
        @endphp

        @if($startPage > 1)
            <a href="{{ $produk->url(1) }}" class="flex items-center justify-center w-10 h-10 rounded-full border-2 border-gray-200 bg-white text-gray-600 font-semibold text-sm hover:bg-gray-50 hover:border-gray-300 hover:scale-110 hover:shadow-md transition-all duration-300">1</a>
            @if($startPage > 2)
                <span class="flex items-center justify-center w-10 h-10 text-gray-400">...</span>
            @endif
        @endif

        @for($page = $startPage; $page <= $endPage; $page++)
            @if($page == $currentPage)
                <span class="flex items-center justify-center w-10 h-10 rounded-full border-2 border-[#502B1C] bg-[#502B1C] text-white font-semibold text-sm scale-110 shadow-lg">{{ $page }}</span>
            @else
                <a href="{{ $produk->url($page) }}" class="flex items-center justify-center w-10 h-10 rounded-full border-2 border-gray-200 bg-white text-gray-600 font-semibold text-sm hover:bg-gray-50 hover:border-gray-300 hover:scale-110 hover:shadow-md transition-all duration-300">{{ $page }}</a>
            @endif
        @endfor

        @if($endPage < $lastPage)
            @if($endPage < $lastPage - 1)
                <span class="flex items-center justify-center w-10 h-10 text-gray-400">...</span>
            @endif
            <a href="{{ $produk->url($lastPage) }}" class="flex items-center justify-center w-10 h-10 rounded-full border-2 border-gray-200 bg-white text-gray-600 font-semibold text-sm hover:bg-gray-50 hover:border-gray-300 hover:scale-110 hover:shadow-md transition-all duration-300">{{ $lastPage }}</a>
        @endif

        <!-- Next Button -->
        @if($produk->hasMorePages())
            <a href="{{ $produk->nextPageUrl() }}" class="flex items-center justify-center w-10 h-10 rounded-full border-2 border-gray-200 bg-white text-gray-600 hover:bg-gray-50 hover:border-gray-300 hover:scale-110 hover:shadow-md transition-all duration-300">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
            </a>
        @else
            <span class="flex items-center justify-center w-10 h-10 rounded-full border-2 border-gray-200 bg-gray-50 text-gray-400 opacity-50 cursor-not-allowed">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
            </span>
        @endif
    </div>
    @endif
</div>

<style>
/* Hanya untuk line-clamp yang tidak ada di Tailwind default */
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>
@endsection