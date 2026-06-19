<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Produk - Admin</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            font-family: 'Poppins', sans-serif;
        }
        body {
            font-family: 'Poppins', sans-serif;
        }
    </style>
</head>
<body class="bg-[#CDC6BF] min-h-screen">
    @include('admin.partials.sidebar')

    <!-- Main Content -->
    <main class="ml-64 p-8">
        <!-- Header -->
        <div class="flex items-center justify-between mb-8">
            <div>
                <h2 class="text-3xl font-bold text-[#502B1C]">Kelola Produk</h2>
                <p class="text-gray-600">Tambah, edit, dan hapus produk</p>
            </div>
            <button onclick="openModal()" class="bg-[#502B1C] text-white px-6 py-3 rounded-lg hover:bg-opacity-90 transition font-medium">
                + Tambah Produk
            </button>
        </div>

        <!-- Success Message -->
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6">
                {{ session('success') }}
            </div>
        @endif

        <!-- Error Message -->
        @if($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6">
                <ul class="list-disc list-inside">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Products Table -->
        <div class="bg-white rounded-xl shadow-md overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-[#502B1C] text-white">
                        <tr>
                            <th class="text-left py-4 px-6 font-semibold">Gambar</th>
                            <th class="text-left py-4 px-6 font-semibold">Nama Produk</th>
                            <th class="text-left py-4 px-6 font-semibold">Kategori</th>
                            <th class="text-left py-4 px-6 font-semibold">Harga</th>
                            <th class="text-left py-4 px-6 font-semibold">Stok</th>
                            <th class="text-center py-4 px-6 font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($products as $product)
                        <tr class="border-b border-gray-200 hover:bg-gray-50">
                            <td class="py-4 px-6">
                                @if($product->url_gambar)
                                    <img src="{{ asset($product->url_gambar) }}" alt="{{ $product->nama_produk }}" class="w-16 h-16 object-cover rounded-lg">
                                @else
                                    <div class="w-16 h-16 bg-gray-200 rounded-lg flex items-center justify-center">
                                        <span class="text-gray-400 text-2xl">📦</span>
                                    </div>
                                @endif
                            </td>
                            <td class="py-4 px-6 font-medium text-gray-900">{{ $product->nama_produk }}</td>
                            <td class="py-4 px-6 text-gray-600">{{ $product->kategori->nama_kategori }}</td>
                            <td class="py-4 px-6 font-semibold text-[#502B1C]">Rp {{ number_format($product->harga, 0, ',', '.') }}</td>
                            <td class="py-4 px-6">
                                <span class="px-3 py-1 text-sm font-semibold {{ $product->stok > 0 ? 'text-green-800 bg-green-100' : 'text-red-800 bg-red-100' }} rounded-full">
                                    {{ $product->stok }}
                                </span>
                            </td>
                            <td class="py-4 px-6">
                                <div class="flex items-center justify-center space-x-2">
                                    <button onclick="editProduct({{ $product->id_produk }})" class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600 transition text-sm">
                                        Edit
                                    </button>
                                    <form action="{{ route('admin.products.delete', $product->id_produk) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600 transition text-sm">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-gray-500">
                                Belum ada produk. Klik "Tambah Produk" untuk menambahkan.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="px-6 py-4">
                {{ $products->links() }}
            </div>
        </div>
    </main>

    <!-- Modal Add/Edit Product -->
    <div id="productModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-2xl max-h-[90vh] overflow-y-auto">
            <div class="p-6 border-b border-gray-200">
                <h3 class="text-2xl font-bold text-[#502B1C]" id="modalTitle">Tambah Produk</h3>
            </div>
            <form id="productForm" action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="p-6">
                @csrf
                <div id="methodField"></div>
                
                <div class="space-y-4">
                    <!-- Nama Produk -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nama Produk</label>
                        <input type="text" name="nama_produk" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#502B1C] focus:border-transparent">
                    </div>

                    <!-- Kategori -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Kategori</label>
                        <select name="id_kategori" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#502B1C] focus:border-transparent">
                            <option value="">Pilih Kategori</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id_kategori }}">{{ $category->nama_kategori }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Harga -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Harga</label>
                        <input type="number" 
                               name="harga" 
                               id="harga"
                               required 
                               min="0" 
                               max="9999999999.99"
                               step="0.01" 
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#502B1C] focus:border-transparent"
                               placeholder="Contoh: 1000000"
                               oninput="formatHarga(this)">
                        <p class="text-xs text-gray-500 mt-1">Maksimal: Rp 9.999.999.999,99</p>
                        @error('harga')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Stok -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Stok</label>
                        <input type="number" name="stok" required min="0" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#502B1C] focus:border-transparent">
                    </div>

                    <!-- Deskripsi -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Deskripsi</label>
                        <textarea name="deskripsi" rows="4" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#502B1C] focus:border-transparent"></textarea>
                    </div>

                    <!-- Gambar -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Gambar Produk</label>
                        <input type="file" name="url_gambar" accept="image/*" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#502B1C] focus:border-transparent">
                        <p class="text-xs text-gray-500 mt-1">Format: JPG, PNG, max 2MB</p>
                    </div>
                </div>

                <div class="flex justify-end space-x-3 mt-6">
                    <button type="button" onclick="closeModal()" class="px-6 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">
                        Batal
                    </button>
                    <button type="submit" class="px-6 py-2 bg-[#502B1C] text-white rounded-lg hover:bg-opacity-90 transition">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Store products data for edit (current page)
        const productsData = {
            @foreach($products as $product)
            {{ $product->id_produk }}: {
                id: {{ $product->id_produk }},
                nama_produk: @json($product->nama_produk),
                id_kategori: {{ $product->id_kategori }},
                harga: {{ $product->harga }},
                stok: {{ $product->stok }},
                deskripsi: @json($product->deskripsi ?? ''),
                url_gambar: @json($product->url_gambar ?? '')
            },
            @endforeach
        };

        function openModal() {
            document.getElementById('productModal').classList.remove('hidden');
            document.getElementById('modalTitle').textContent = 'Tambah Produk';
            document.getElementById('productForm').reset();
            document.getElementById('productForm').action = "{{ route('admin.products.store') }}";
            document.getElementById('methodField').innerHTML = '';
            
            // Reset file input
            const fileInput = document.querySelector('input[name="url_gambar"]');
            if (fileInput) {
                fileInput.value = '';
            }
            
            // Remove image preview if exists
            const imagePreview = document.getElementById('imagePreview');
            if (imagePreview) {
                imagePreview.remove();
            }
        }

        function closeModal() {
            document.getElementById('productModal').classList.add('hidden');
        }

        function editProduct(id) {
            console.log('editProduct called with id:', id);
            console.log('productsData:', productsData);
            
            // Open modal first
            const modal = document.getElementById('productModal');
            if (!modal) {
                alert('Modal tidak ditemukan');
                return;
            }
            modal.classList.remove('hidden');
            document.getElementById('modalTitle').textContent = 'Edit Produk';
            
            // Try to get product from current page data first
            let product = productsData[id];
            console.log('Product from current page:', product);
            
            // If not found in current page, fetch via AJAX
            if (!product) {
                console.log('Product not in current page, fetching via AJAX...');
                // Show loading overlay
                const form = document.getElementById('productForm');
                if (!form) {
                    alert('Form tidak ditemukan');
                    return;
                }
                form.style.opacity = '0.5';
                form.style.pointerEvents = 'none';
                
                // Fetch product data
                fetch(`{{ url('/admin/products') }}/${id}/edit-data`, {
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                    .then(response => {
                        console.log('Response status:', response.status);
                        if (!response.ok) {
                            throw new Error('Network response was not ok: ' + response.status);
                        }
                        return response.json();
                    })
                    .then(data => {
                        console.log('Fetched product data:', data);
                        product = data;
                        form.style.opacity = '1';
                        form.style.pointerEvents = 'auto';
                        fillEditForm(id, product);
                    })
                    .catch(error => {
                        console.error('Error fetching product:', error);
                        form.style.opacity = '1';
                        form.style.pointerEvents = 'auto';
                        alert('Gagal memuat data produk: ' + error.message + '\nSilakan refresh halaman dan coba lagi.');
                        closeModal();
                    });
                return;
            }
            
            // Product found in current page, fill form immediately
            console.log('Product found in current page, filling form...');
            fillEditForm(id, product);
        }

        function fillEditForm(id, product) {
            console.log('Filling form for product:', id, product);
            
            // Make sure modal is open
            const modal = document.getElementById('productModal');
            if (modal) {
                modal.classList.remove('hidden');
            }
            const modalTitle = document.getElementById('modalTitle');
            if (modalTitle) {
                modalTitle.textContent = 'Edit Produk';
            }
            
            // Wait a bit for DOM to be ready
            setTimeout(() => {
                // Fill form with product data
                const namaInput = document.querySelector('input[name="nama_produk"]');
                const kategoriSelect = document.querySelector('select[name="id_kategori"]');
                const hargaInput = document.querySelector('input[name="harga"]');
                const stokInput = document.querySelector('input[name="stok"]');
                const deskripsiTextarea = document.querySelector('textarea[name="deskripsi"]');
                
                console.log('Form elements found:', {
                    namaInput: !!namaInput,
                    kategoriSelect: !!kategoriSelect,
                    hargaInput: !!hargaInput,
                    stokInput: !!stokInput,
                    deskripsiTextarea: !!deskripsiTextarea
                });
                
                if (namaInput) {
                    namaInput.value = product.nama_produk || '';
                    console.log('Set nama_produk:', namaInput.value);
                } else {
                    console.error('namaInput not found!');
                }
                
                if (kategoriSelect) {
                    kategoriSelect.value = product.id_kategori || '';
                    console.log('Set id_kategori:', kategoriSelect.value);
                } else {
                    console.error('kategoriSelect not found!');
                }
                
                if (hargaInput) {
                    hargaInput.value = product.harga || '';
                    console.log('Set harga:', hargaInput.value);
                } else {
                    console.error('hargaInput not found!');
                }
                
                if (stokInput) {
                    stokInput.value = product.stok || '';
                    console.log('Set stok:', stokInput.value);
                } else {
                    console.error('stokInput not found!');
                }
                
                if (deskripsiTextarea) {
                    deskripsiTextarea.value = product.deskripsi || '';
                    console.log('Set deskripsi:', deskripsiTextarea.value);
                } else {
                    console.error('deskripsiTextarea not found!');
                }
                
                // Set form action to update route
                const form = document.getElementById('productForm');
                if (form) {
                    const updateUrl = "{{ route('admin.products.update', ':id') }}".replace(':id', id);
                    form.action = updateUrl;
                    console.log('Set form action to:', updateUrl);
                    
                    // Add method field for PUT
                    const methodField = document.getElementById('methodField');
                    if (methodField) {
                        methodField.innerHTML = '<input type="hidden" name="_method" value="PUT">';
                        console.log('Added PUT method field');
                    } else {
                        console.error('methodField not found!');
                    }
                } else {
                    console.error('productForm not found!');
                }
                
                // Show current image if exists
                let imagePreview = document.getElementById('imagePreview');
                if (product.url_gambar) {
                    if (!imagePreview) {
                        const imageDiv = document.createElement('div');
                        imageDiv.id = 'imagePreview';
                        imageDiv.className = 'mt-2';
                        const fileInput = document.querySelector('input[name="url_gambar"]');
                        if (fileInput && fileInput.parentNode) {
                            fileInput.parentNode.insertBefore(imageDiv, fileInput.nextSibling);
                        }
                    }
                imagePreview = document.getElementById('imagePreview');
                if (imagePreview) {
                    // Handle both old storage path and new images/produk path
                    let imageUrl = product.url_gambar;
                    if (imageUrl.startsWith('storage/')) {
                        imageUrl = imageUrl.replace('storage/', '');
                    }
                    if (!imageUrl.startsWith('images/')) {
                        imageUrl = 'images/produk/' + imageUrl;
                    }
                    imagePreview.innerHTML = `
                        <p class="text-xs text-gray-500 mb-2">Gambar saat ini:</p>
                        <img src="{{ asset('') }}${imageUrl}" 
                             alt="Current image" 
                             class="w-32 h-32 object-cover rounded-lg border border-gray-300">
                        <p class="text-xs text-gray-500 mt-1">Pilih file baru untuk mengganti gambar</p>
                    `;
                }
            } else {
                if (imagePreview) {
                    imagePreview.remove();
                }
            }
            }, 100);
        }

        // Format harga input
        function formatHarga(input) {
            let value = input.value;
            // Remove non-numeric characters except decimal point
            value = value.replace(/[^\d.]/g, '');
            
            // Check if value exceeds maximum
            if (parseFloat(value) > 9999999999.99) {
                input.value = '9999999999.99';
                alert('Harga maksimal adalah Rp 9.999.999.999,99');
            } else {
                input.value = value;
            }
        }

        // Validate form before submit
        document.getElementById('productForm').addEventListener('submit', function(e) {
            const hargaInput = document.getElementById('harga');
            const hargaValue = parseFloat(hargaInput.value);
            
            if (hargaValue > 9999999999.99) {
                e.preventDefault();
                alert('Harga maksimal adalah Rp 9.999.999.999,99');
                hargaInput.focus();
                return false;
            }
            
            if (hargaValue < 0) {
                e.preventDefault();
                alert('Harga tidak boleh negatif');
                hargaInput.focus();
                return false;
            }
        });
    </script>
</body>
</html>