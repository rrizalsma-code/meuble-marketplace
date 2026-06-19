<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Kategori - Admin</title>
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
                <h2 class="text-3xl font-bold text-[#502B1C]">Kelola Kategori</h2>
                <p class="text-gray-600">Tambah, edit, dan hapus kategori produk</p>
            </div>
            <button onclick="openModal()" class="bg-[#502B1C] text-white px-6 py-3 rounded-lg hover:bg-opacity-90 transition font-medium">
                + Tambah Kategori
            </button>
        </div>

        <!-- Messages -->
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

        <!-- Categories Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @forelse($categories as $category)
                <div class="bg-white rounded-xl shadow-md p-6 hover:shadow-lg transition">
                    <div class="flex items-center justify-between mb-4">
                        <div class="bg-[#502B1C] bg-opacity-10 rounded-full p-3">
                            <svg class="w-8 h-8 text-[#502B1C]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                            </svg>
                        </div>
                        <span class="text-2xl font-bold text-[#502B1C]">{{ $category->produk_count }}</span>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">{{ $category->nama_kategori }}</h3>
                    <div class="flex space-x-2">
                        <button onclick="editCategory({{ $category->id_kategori }}, '{{ $category->nama_kategori }}')" class="flex-1 bg-blue-500 text-white px-3 py-2 rounded-lg hover:bg-blue-600 transition text-sm">
                            Edit
                        </button>
                        <form action="{{ route('admin.categories.delete', $category->id_kategori) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus kategori ini?')" class="flex-1">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-full bg-red-500 text-white px-3 py-2 rounded-lg hover:bg-red-600 transition text-sm">
                                Hapus
                            </button>
                        </form>
                    </div>
                    <p class="text-xs text-gray-500 mt-3">{{ $category->produk_count }} produk</p>
                </div>
            @empty
                <div class="col-span-full text-center py-12">
                    <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                    </svg>
                    <p class="text-lg font-medium text-gray-500">Belum ada kategori</p>
                    <p class="text-sm text-gray-400">Klik "Tambah Kategori" untuk menambahkan</p>
                </div>
            @endforelse
        </div>
    </main>

    <!-- Modal Add/Edit Category -->
    <div id="categoryModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-md">
            <div class="p-6 border-b border-gray-200">
                <h3 class="text-2xl font-bold text-[#502B1C]" id="modalTitle">Tambah Kategori</h3>
            </div>
            <form id="categoryForm" action="{{ route('admin.categories.store') }}" method="POST" class="p-6">
                @csrf
                <div id="methodField"></div>
                
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nama Kategori</label>
                    <input type="text" 
                           id="nama_kategori" 
                           name="nama_kategori" 
                           required 
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#502B1C] focus:border-transparent"
                           placeholder="Masukkan nama kategori">
                </div>

                <div class="flex justify-end space-x-3">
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
        function openModal() {
            document.getElementById('categoryModal').classList.remove('hidden');
            document.getElementById('modalTitle').textContent = 'Tambah Kategori';
            document.getElementById('categoryForm').reset();
            document.getElementById('categoryForm').action = "{{ route('admin.categories.store') }}";
            document.getElementById('methodField').innerHTML = '';
        }

        function closeModal() {
            document.getElementById('categoryModal').classList.add('hidden');
        }

        function editCategory(id, name) {
            document.getElementById('categoryModal').classList.remove('hidden');
            document.getElementById('modalTitle').textContent = 'Edit Kategori';
            document.getElementById('nama_kategori').value = name;
            document.getElementById('categoryForm').action = `/admin/categories/${id}`;
            document.getElementById('methodField').innerHTML = '@method("PUT")';
        }

        // Close modal when clicking outside
        document.getElementById('categoryModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeModal();
            }
        });
    </script>
</body>
</html>