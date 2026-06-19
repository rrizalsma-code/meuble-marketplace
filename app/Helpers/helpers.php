<?php

/**
 * Helper Functions untuk Project Mebel
 * Letakkan file ini di: app/Helpers/helpers.php
 */

if (!function_exists('formatRupiah')) {
    /**
     * Format angka menjadi format Rupiah
     */
    function formatRupiah($angka)
    {
        return 'Rp ' . number_format($angka, 0, ',', '.');
    }
}

if (!function_exists('isAdmin')) {
    /**
     * Cek apakah user yang login adalah admin
     */
    function isAdmin()
    {
        return session('role') === 'admin';
    }
}

if (!function_exists('isLoggedIn')) {
    /**
     * Cek apakah user sudah login
     */
    function isLoggedIn()
    {
        return session()->has('id_pengguna');
    }
}

if (!function_exists('currentUser')) {
    /**
     * Get data user yang sedang login
     */
    function currentUser()
    {
        return [
            'id' => session('id_pengguna'),
            'nama' => session('nama'),
            'email' => session('email'),
            'role' => session('role'),
        ];
    }
}

if (!function_exists('productImage')) {
    /**
     * Get URL gambar produk atau placeholder
     * Support both old storage path and new public/images/produk path
     */
    function productImage($url_gambar)
    {
        if (!$url_gambar) {
            return 'https://via.placeholder.com/400x400/CDC6BF/502B1C?text=No+Image';
        }
        
        // Check if it's new path (images/produk/)
        if (str_starts_with($url_gambar, 'images/produk/')) {
            $publicPath = public_path($url_gambar);
            if (file_exists($publicPath)) {
                return asset($url_gambar);
            }
        }
        
        // Check if it's old storage path
        if (str_starts_with($url_gambar, 'storage/') || str_starts_with($url_gambar, 'products/')) {
            $storagePath = storage_path('app/public/' . str_replace('storage/', '', $url_gambar));
            if (file_exists($storagePath)) {
                return asset('storage/' . str_replace('storage/', '', $url_gambar));
            }
        }
        
        // Try direct path
        $directPath = public_path($url_gambar);
        if (file_exists($directPath)) {
            return asset($url_gambar);
        }
        
        // Return placeholder image
        return 'https://via.placeholder.com/400x400/CDC6BF/502B1C?text=No+Image';
    }
}

if (!function_exists('statusBadge')) {
    /**
     * Generate badge HTML untuk status pembayaran
     */
    function statusBadge($status)
    {
        if ($status === 'belum_dibayar') {
            return '<span class="px-3 py-1 text-xs font-semibold text-yellow-800 bg-yellow-100 rounded-full">Belum Dibayar</span>';
        } else {
            return '<span class="px-3 py-1 text-xs font-semibold text-green-800 bg-green-100 rounded-full">Sudah Dibayar</span>';
        }
    }
}

if (!function_exists('formatTanggal')) {
    /**
     * Format tanggal Indonesia
     */
    function formatTanggal($tanggal, $format = 'd F Y')
    {
        $bulan = [
            1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
        ];
        
        $date = date_create($tanggal);
        $day = date_format($date, 'd');
        $month = $bulan[(int)date_format($date, 'm')];
        $year = date_format($date, 'Y');
        $time = date_format($date, 'H:i');
        
        if ($format === 'd F Y') {
            return "$day $month $year";
        } elseif ($format === 'd F Y H:i') {
            return "$day $month $year $time";
        }
        
        return date_format($date, $format);
    }
}

if (!function_exists('cartCount')) {
    /**
     * Get jumlah item di keranjang
     */
    function cartCount()
    {
        if (!isLoggedIn()) {
            return 0;
        }
        
        $keranjang = \App\Models\Keranjang::where('id_pengguna', session('id_pengguna'))->first();
        
        if (!$keranjang) {
            return 0;
        }
        
        return \App\Models\KeranjangProduk::where('id_keranjang', $keranjang->id_keranjang)->sum('jumlah');
    }
}

if (!function_exists('activeMenu')) {
    /**
     * Set active class untuk menu
     */
    function activeMenu($routeName, $activeClass = 'active', $defaultClass = '')
    {
        return request()->routeIs($routeName) ? $activeClass : $defaultClass;
    }
}