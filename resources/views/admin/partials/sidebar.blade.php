<!-- Sidebar -->
<aside class="w-64 bg-[#502B1C] min-h-screen fixed left-0 top-0 shadow-xl z-40 flex flex-col">
    <!-- Header Section -->
    <div class="p-6 flex-shrink-0">
        <!-- Logo -->
        <div class="flex items-center justify-center mb-4">
            <div class="w-28 h-28 mx-auto flex items-center justify-center">
                <img src="{{ asset('images/logop.jpeg') }}" alt="Sadam Art Logo" class="w-28 h-28 object-contain rounded-2xl">
            </div>
        </div>
        <h1 class="text-white text-xl font-bold text-center mb-2">Toko Mebel</h1>
        <p class="text-[#CDC6BF] text-sm text-center">Admin Panel</p>
    </div>

    <!-- Navigation Menu - Flexible and Scrollable -->
    <nav class="flex-1 px-6 py-4 overflow-y-auto space-y-2">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center px-4 py-3 text-{{ request()->routeIs('admin.dashboard') ? 'white bg-white bg-opacity-20' : '[#CDC6BF]' }} rounded-lg hover:bg-white hover:bg-opacity-10 transition">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
            </svg>
            Dashboard
        </a>
        <a href="{{ route('admin.products') }}" class="flex items-center px-4 py-3 text-{{ request()->routeIs('admin.products*') ? 'white bg-white bg-opacity-20' : '[#CDC6BF]' }} rounded-lg hover:bg-white hover:bg-opacity-10 transition">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
            </svg>
            Produk
        </a>
        <a href="{{ route('admin.categories') }}" class="flex items-center px-4 py-3 text-{{ request()->routeIs('admin.categories*') ? 'white bg-white bg-opacity-20' : '[#CDC6BF]' }} rounded-lg hover:bg-white hover:bg-opacity-10 transition">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
            </svg>
            Kategori
        </a>
        <a href="{{ route('admin.orders') }}" class="flex items-center px-4 py-3 text-{{ request()->routeIs('admin.orders*') ? 'white bg-white bg-opacity-20' : '[#CDC6BF]' }} rounded-lg hover:bg-white hover:bg-opacity-10 transition">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
            </svg>
            Pesanan
        </a>
        <a href="{{ route('admin.history') }}" class="flex items-center px-4 py-3 text-{{ request()->routeIs('admin.history*') ? 'white bg-white bg-opacity-20' : '[#CDC6BF]' }} rounded-lg hover:bg-white hover:bg-opacity-10 transition">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            Riwayat
        </a>
    </nav>

    <!-- Logout Button - Fixed at Bottom -->
    <div class="p-6 border-t border-white border-opacity-10 flex-shrink-0">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="w-full flex items-center justify-center px-4 py-3 bg-red-600 text-white rounded-lg hover:bg-red-700 transition shadow-lg">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                </svg>
                Logout
            </button>
        </form>
    </div>
</aside>