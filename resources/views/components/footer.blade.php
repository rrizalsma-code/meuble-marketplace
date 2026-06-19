<footer class="bg-[#CDC6BF] mt-16">
    <div class="container mx-auto px-4 md:px-8 lg:px-16 py-12">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 md:ml-4">
            <!-- Contact Info -->
            <div>
                <p class="text-gray-800 mb-4">
                    Jalan Brigdend Suloyo No 13, Sukarepo,<br>
                    Bojonegoro, Bojonegoro, Jawa Timur
                </p>
            </div>
            
            <!-- Categories -->
            <div>
                <h3 class="font-bold text-gray-800 mb-4">Categories</h3>
                <ul class="space-y-2">
                    @php
                        $footerKategori = \App\Models\Kategori::whereIn('nama_kategori', ['Meja', 'Kursi', 'Lemari', 'Aksesoris'])->get();
                    @endphp
                    
                    @forelse($footerKategori as $kat)
                        <li>
                            <a href="{{ route('produk.by.kategori', $kat->id_kategori) }}" 
                               class="text-gray-700 hover:text-gray-900 transition duration-200">
                                {{ $kat->nama_kategori }}
                            </a>
                        </li>
                    @empty
                        <li>
                            <a href="{{ route('catalog') }}" class="text-gray-700 hover:text-gray-900 transition duration-200">Meja</a>
                        </li>
                        <li>
                            <a href="{{ route('catalog') }}" class="text-gray-700 hover:text-gray-900 transition duration-200">Kursi</a>
                        </li>
                        <li>
                            <a href="{{ route('catalog') }}" class="text-gray-700 hover:text-gray-900 transition duration-200">Lemari</a>
                        </li>
                        <li>
                            <a href="{{ route('catalog') }}" class="text-gray-700 hover:text-gray-900 transition duration-200">Aksesoris</a>
                        </li>
                    @endforelse
                </ul>
            </div>
            
            <!-- About & Contact -->
            <div>
                <h3 class="font-bold text-gray-800 mb-4">About Us</h3>
                <ul class="space-y-2">
                    <li>
                        <a href="{{ route('about') }}" class="text-gray-700 hover:text-gray-900 transition duration-200">Blog</a>
                    </li>
                </ul>
                
                <h3 class="font-bold text-gray-800 mt-6 mb-4">Contact Us</h3>
                <ul class="space-y-2">
                    <li>
                        <a href="{{ route('about') }}#contact" class="text-gray-700 hover:text-gray-900 transition duration-200">FAQ</a>
                    </li>
                </ul>
            </div>
        </div>
        
        <!-- Copyright -->
        <div class="border-t border-gray-400 mt-8 pt-6 text-center">
            <p class="text-gray-700 text-sm">
                © Sadam ART Furniture | Semua Hak Cipta Dilindungi Undang-Undang
            </p>
        </div>
    </div>
</footer>