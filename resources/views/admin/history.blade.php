<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pesanan - Admin</title>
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
            <h2 class="text-3xl font-bold text-[#502B1C]">Riwayat Pesanan</h2>
            <p class="text-gray-600">Daftar pesanan yang sudah dibayar</p>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-green-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">Total Transaksi</p>
                        <h3 class="text-3xl font-bold text-green-600 mt-2">{{ $history->total() }}</h3>
                    </div>
                    <div class="bg-green-100 rounded-full p-3">
                        <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-blue-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">Total Pendapatan</p>
                        <h3 class="text-2xl font-bold text-blue-600 mt-2">Rp {{ number_format($history->sum('total_harga'), 0, ',', '.') }}</h3>
                    </div>
                    <div class="bg-blue-100 rounded-full p-3">
                        <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-purple-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">Rata-rata Transaksi</p>
                        <h3 class="text-2xl font-bold text-purple-600 mt-2">
                            @if($history->count() > 0)
                                Rp {{ number_format($history->sum('total_harga') / $history->count(), 0, ',', '.') }}
                            @else
                                Rp 0
                            @endif
                        </h3>
                    </div>
                    <div class="bg-purple-100 rounded-full p-3">
                        <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"/>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- History Table -->
        <div class="bg-white rounded-xl shadow-md overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-[#502B1C] text-white">
                        <tr>
                            <th class="text-left py-4 px-6 font-semibold">ID</th>
                            <th class="text-left py-4 px-6 font-semibold">Pengguna</th>
                            <th class="text-left py-4 px-6 font-semibold">Email</th>
                            <th class="text-left py-4 px-6 font-semibold">Total Harga</th>
                            <th class="text-left py-4 px-6 font-semibold">Tanggal</th>
                            <th class="text-center py-4 px-6 font-semibold">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($history as $item)
                        <tr class="border-b border-gray-200 hover:bg-gray-50">
                            <td class="py-4 px-6 font-semibold text-[#502B1C]">#{{ $item->id_transaksi }}</td>
                            <td class="py-4 px-6">
                                <p class="font-medium text-gray-900">{{ $item->pengguna->nama }}</p>
                                <p class="text-xs text-gray-500">{{ $item->pengguna->no_hp ?? '-' }}</p>
                            </td>
                            <td class="py-4 px-6 text-gray-600">{{ $item->pengguna->email }}</td>
                            <td class="py-4 px-6 font-bold text-lg text-green-600">
                                Rp {{ number_format($item->total_harga, 0, ',', '.') }}
                            </td>
                            <td class="py-4 px-6 text-gray-600">
                                {{ $item->tanggal_transaksi->format('d M Y') }}<br>
                                <span class="text-xs text-gray-500">{{ $item->tanggal_transaksi->format('H:i') }}</span>
                            </td>
                            <td class="py-4 px-6 text-center">
                                <span class="px-4 py-2 text-sm font-semibold text-green-800 bg-green-100 rounded-full inline-flex items-center">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    Lunas
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-gray-500">
                                <div class="flex flex-col items-center">
                                    <svg class="w-16 h-16 text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <p class="text-lg font-medium">Tidak ada riwayat</p>
                                    <p class="text-sm">Belum ada transaksi yang diselesaikan</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($history->hasPages())
                <div class="px-6 py-4 border-t border-gray-200">
                    {{ $history->links() }}
                </div>
            @endif
        </div>
    </main>
</body>
</html>