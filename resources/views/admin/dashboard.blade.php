<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Toko Mebel</title>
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
        <main class="flex-1 ml-64 p-8">
            <!-- Header -->
            <div class="mb-8">
                <h2 class="text-3xl font-bold text-[#502B1C]">Dashboard</h2>
                <p class="text-gray-600">Selamat datang, {{ Session::get('nama') }}!</p>
            </div>

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <!-- Total Produk -->
                <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-[#502B1C]">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 text-sm font-medium">Total Produk</p>
                            <h3 class="text-3xl font-bold text-[#502B1C] mt-2">{{ $totalProduk }}</h3>
                        </div>
                        <div class="bg-[#502B1C] bg-opacity-10 rounded-full p-3">
                            <svg class="w-8 h-8 text-[#502B1C]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Pesanan Baru -->
                <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-blue-500">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 text-sm font-medium">Pesanan Baru</p>
                            <h3 class="text-3xl font-bold text-blue-600 mt-2">{{ $pesananBaru }}</h3>
                        </div>
                        <div class="bg-blue-100 rounded-full p-3">
                            <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Total Pengguna -->
                <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-green-500">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 text-sm font-medium">Total Pengguna</p>
                            <h3 class="text-3xl font-bold text-green-600 mt-2">{{ $totalPengguna }}</h3>
                        </div>
                        <div class="bg-green-100 rounded-full p-3">
                            <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Total Pendapatan -->
                <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-yellow-500">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 text-sm font-medium">Total Pendapatan</p>
                            <h3 class="text-2xl font-bold text-yellow-600 mt-2">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</h3>
                        </div>
                        <div class="bg-yellow-100 rounded-full p-3">
                            <svg class="w-8 h-8 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Orders -->
            <div class="bg-white rounded-xl shadow-md p-6">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-xl font-bold text-[#502B1C]">Pesanan Terbaru</h3>
                    <a href="{{ route('admin.orders') }}" class="text-[#502B1C] hover:underline text-sm font-medium">
                        Lihat Semua →
                    </a>
                </div>

                @if($recentOrders->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <tr class="border-b border-gray-200">
                                    <th class="text-left py-3 px-4 text-sm font-semibold text-gray-700">ID</th>
                                    <th class="text-left py-3 px-4 text-sm font-semibold text-gray-700">Pengguna</th>
                                    <th class="text-left py-3 px-4 text-sm font-semibold text-gray-700">Total</th>
                                    <th class="text-left py-3 px-4 text-sm font-semibold text-gray-700">Status</th>
                                    <th class="text-left py-3 px-4 text-sm font-semibold text-gray-700">Tanggal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentOrders as $order)
                                <tr class="border-b border-gray-100 hover:bg-gray-50">
                                    <td class="py-3 px-4 text-sm">#{{ $order->id_transaksi }}</td>
                                    <td class="py-3 px-4 text-sm">{{ $order->pengguna->nama }}</td>
                                    <td class="py-3 px-4 text-sm font-semibold">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</td>
                                    <td class="py-3 px-4">
                                        @if($order->status_pembayaran == 'belum_dibayar')
                                            <span class="px-3 py-1 text-xs font-semibold text-yellow-800 bg-yellow-100 rounded-full">Belum Dibayar</span>
                                        @else
                                            <span class="px-3 py-1 text-xs font-semibold text-green-800 bg-green-100 rounded-full">Sudah Dibayar</span>
                                        @endif
                                    </td>
                                    <td class="py-3 px-4 text-sm text-gray-600">{{ $order->tanggal_transaksi->format('d M Y, H:i') }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-gray-500 text-center py-8">Belum ada pesanan</p>
                @endif
            </div>
        </main>
    </div>
</body>
</html>