<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pesanan - Admin</title>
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
        <div class="mb-8">
            <h2 class="text-3xl font-bold text-[#502B1C]">Kelola Pesanan</h2>
            <p class="text-gray-600">Daftar pesanan yang belum dibayar</p>
        </div>

        <!-- Success Message -->
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6">
                {{ session('success') }}
            </div>
        @endif

        <!-- Orders Table -->
        <div class="bg-white rounded-xl shadow-md overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-[#502B1C] text-white">
                        <tr>
                            <th class="text-left py-4 px-6 font-semibold">ID Pesanan</th>
                            <th class="text-left py-4 px-6 font-semibold">Pengguna</th>
                            <th class="text-left py-4 px-6 font-semibold">Kontak</th>
                            <th class="text-left py-4 px-6 font-semibold">Total Harga</th>
                            <th class="text-left py-4 px-6 font-semibold">Status</th>
                            <th class="text-left py-4 px-6 font-semibold">Tanggal</th>
                            <th class="text-center py-4 px-6 font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($orders as $order)
                        <tr class="border-b border-gray-200 hover:bg-gray-50">
                            <td class="py-4 px-6 font-semibold text-[#502B1C]">#{{ $order->id_transaksi }}</td>
                            <td class="py-4 px-6">
                                <div>
                                    <p class="font-medium text-gray-900">{{ $order->pengguna->nama }}</p>
                                    <p class="text-sm text-gray-500">{{ $order->pengguna->email }}</p>
                                </div>
                            </td>
                            <td class="py-4 px-6 text-gray-600">
                                {{ $order->pengguna->no_hp ?? '-' }}
                            </td>
                            <td class="py-4 px-6 font-bold text-lg text-[#502B1C]">
                                Rp {{ number_format($order->total_harga, 0, ',', '.') }}
                            </td>
                            <td class="py-4 px-6">
                                @if($order->status_pembayaran == 'belum_dibayar')
                                    <span class="px-3 py-1 text-xs font-semibold text-yellow-800 bg-yellow-100 rounded-full">
                                        Belum Dibayar
                                    </span>
                                @else
                                    <span class="px-3 py-1 text-xs font-semibold text-green-800 bg-green-100 rounded-full">
                                        Sudah Dibayar
                                    </span>
                                @endif
                            </td>
                            <td class="py-4 px-6 text-gray-600">
                                @php
                                    $tanggal = is_string($order->tanggal_transaksi) 
                                        ? \Carbon\Carbon::parse($order->tanggal_transaksi) 
                                        : $order->tanggal_transaksi;
                                @endphp
                                {{ $tanggal->format('d M Y') }}<br>
                                <span class="text-xs text-gray-500">{{ $tanggal->format('H:i') }}</span>
                            </td>
                            <td class="py-4 px-6">
                                <div class="flex items-center justify-center space-x-2">
                                    <button onclick="viewDetail({{ $order->id_transaksi }})" class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600 transition text-sm">
                                        Detail
                                    </button>
                                    @if($order->status_pembayaran == 'belum_dibayar')
                                        <form action="{{ route('admin.orders.paid', $order->id_transaksi) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded-lg hover:bg-green-600 transition text-sm">
                                                ✓ Tandai Lunas
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-gray-500">
                                <div class="flex flex-col items-center">
                                    <svg class="w-16 h-16 text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                    </svg>
                                    <p class="text-lg font-medium">Tidak ada pesanan</p>
                                    <p class="text-sm">Belum ada pesanan yang perlu diproses</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($orders->hasPages())
                <div class="px-6 py-4 border-t border-gray-200">
                    {{ $orders->links() }}
                </div>
            @endif
        </div>
    </main>

    <!-- Modal Detail -->
    <div id="detailModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-3xl max-h-[90vh] overflow-y-auto">
            <div class="p-6 border-b border-gray-200 flex items-center justify-between">
                <h3 class="text-2xl font-bold text-[#502B1C]">Detail Pesanan</h3>
                <button onclick="closeDetailModal()" class="text-gray-500 hover:text-gray-700">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
            <div id="detailContent" class="p-6">
                <!-- Content will be loaded here -->
            </div>
        </div>
    </div>

    <script>
        function viewDetail(orderId) {
            document.getElementById('detailModal').classList.remove('hidden');
            document.getElementById('detailContent').innerHTML = '<p class="text-center py-8">Loading...</p>';
            
            // Fetch order detail via AJAX
            fetch(`{{ route('admin.orders.detail', ':id') }}`.replace(':id', orderId), {
                method: 'GET',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const order = data.order;
                    const statusBadge = order.status_pembayaran === 'belum_dibayar' 
                        ? '<span class="px-3 py-1 text-xs font-semibold text-yellow-800 bg-yellow-100 rounded-full">Belum Dibayar</span>'
                        : '<span class="px-3 py-1 text-xs font-semibold text-green-800 bg-green-100 rounded-full">Sudah Dibayar</span>';
                    
                    document.getElementById('detailContent').innerHTML = `
                        <div class="space-y-6">
                            <!-- Order Info -->
                            <div class="border-b border-gray-200 pb-4">
                                <h4 class="text-lg font-semibold text-gray-800 mb-4">Informasi Pesanan</h4>
                                <div class="grid grid-cols-2 gap-4 text-sm">
                                    <div>
                                        <span class="text-gray-600">ID Pesanan:</span>
                                        <span class="font-semibold text-gray-800 ml-2">#${order.id_transaksi}</span>
                                    </div>
                                    <div>
                                        <span class="text-gray-600">Tanggal:</span>
                                        <span class="font-semibold text-gray-800 ml-2">${order.tanggal_transaksi}</span>
                                    </div>
                                    <div>
                                        <span class="text-gray-600">Status:</span>
                                        <span class="ml-2">${statusBadge}</span>
                                    </div>
                                    <div>
                                        <span class="text-gray-600">Total Harga:</span>
                                        <span class="font-bold text-[#502B1C] ml-2">Rp ${order.total_harga}</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Customer Info -->
                            <div class="border-b border-gray-200 pb-4">
                                <h4 class="text-lg font-semibold text-gray-800 mb-4">Informasi Pelanggan</h4>
                                <div class="space-y-2 text-sm">
                                    <div>
                                        <span class="text-gray-600">Nama:</span>
                                        <span class="font-semibold text-gray-800 ml-2">${order.pengguna.nama}</span>
                                    </div>
                                    <div>
                                        <span class="text-gray-600">Email:</span>
                                        <span class="font-semibold text-gray-800 ml-2">${order.pengguna.email}</span>
                                    </div>
                                    <div>
                                        <span class="text-gray-600">No. HP:</span>
                                        <span class="font-semibold text-gray-800 ml-2">${order.pengguna.no_hp}</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Order Items -->
                            <div class="border-b border-gray-200 pb-4">
                                <h4 class="text-lg font-semibold text-gray-800 mb-4">Daftar Produk</h4>
                                ${order.items && order.items.length > 0 ? `
                                    <div class="space-y-3">
                                        ${order.items.map((item, index) => `
                                            <div class="flex items-start gap-4 p-3 bg-gray-50 rounded-lg">
                                                <div class="flex-shrink-0 w-16 h-16 bg-gray-200 rounded-lg overflow-hidden">
                                                    ${item.url_gambar ? 
                                                        `<img src="${item.url_gambar}" alt="${item.nama_produk}" class="w-full h-full object-cover">` :
                                                        `<div class="w-full h-full flex items-center justify-center text-gray-400 text-xs">No Image</div>`
                                                    }
                                                </div>
                                                <div class="flex-grow">
                                                    <h5 class="font-semibold text-gray-800 mb-1">${item.nama_produk}</h5>
                                                    <p class="text-xs text-gray-600 mb-2">Kategori: ${item.kategori}</p>
                                                    <div class="flex justify-between items-center text-sm">
                                                        <span class="text-gray-600">
                                                            ${item.jumlah} x Rp ${item.harga_satuan}
                                                        </span>
                                                        <span class="font-semibold text-[#502B1C]">
                                                            Rp ${item.subtotal}
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                        `).join('')}
                                    </div>
                                ` : `
                                    <p class="text-sm text-gray-600 text-center py-4">Tidak ada item produk</p>
                                `}
                            </div>

                            <!-- Action Buttons -->
                            ${order.status_pembayaran === 'belum_dibayar' ? `
                                <div class="flex gap-3">
                                    <button onclick="cancelOrder(${order.id_transaksi})" 
                                            class="flex-1 bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600 transition text-sm font-semibold">
                                        Batalkan Pesanan
                                    </button>
                                </div>
                            ` : ''}
                        </div>
                    `;
                } else {
                    document.getElementById('detailContent').innerHTML = '<p class="text-center py-8 text-red-600">Gagal memuat detail pesanan</p>';
                }
            })
            .catch(error => {
                console.error('Error:', error);
                document.getElementById('detailContent').innerHTML = '<p class="text-center py-8 text-red-600">Terjadi kesalahan saat memuat detail pesanan</p>';
            });
        }

        function closeDetailModal() {
            document.getElementById('detailModal').classList.add('hidden');
        }

        function cancelOrder(orderId) {
            if (!confirm('Apakah Anda yakin ingin membatalkan pesanan ini? Stok produk akan dikembalikan.')) {
                return;
            }

            fetch(`{{ route('admin.orders.cancel', ':id') }}`.replace(':id', orderId), {
                method: 'DELETE',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert(data.message);
                    // Close modal and reload page
                    closeDetailModal();
                    window.location.reload();
                } else {
                    alert(data.message || 'Gagal membatalkan pesanan');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terjadi kesalahan saat membatalkan pesanan');
            });
        }
    </script>
</body>
</html>