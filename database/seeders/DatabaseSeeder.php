<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kategori;
use App\Models\Produk;
use App\Models\Pengguna;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create User
        Pengguna::create([
            'nama' => 'Admin Sadam Art',
            'email' => 'admin@sadamart.com',
            'password' => Hash::make('password'),
            'no_hp' => '081234567890',
        ]);

        Pengguna::create([
            'nama' => 'Customer Test',
            'email' => 'customer@test.com',
            'password' => Hash::make('password'),
            'no_hp' => '082345678901',
        ]);

        // Create Categories
        $kategori = [
            ['nama_kategori' => 'Terlaris'],
            ['nama_kategori' => 'Termuka'],
            ['nama_kategori' => 'Termahal'],
            ['nama_kategori' => 'Kursi'],
            ['nama_kategori' => 'Meja'],
            ['nama_kategori' => 'Lemari'],
            ['nama_kategori' => 'Aksesoris'],
        ];

        foreach ($kategori as $kat) {
            Kategori::create($kat);
        }

        // Get kategori IDs
        $kursiId = Kategori::where('nama_kategori', 'Kursi')->first()->id_kategori;
        $mejaId = Kategori::where('nama_kategori', 'Meja')->first()->id_kategori;
        $lemariId = Kategori::where('nama_kategori', 'Lemari')->first()->id_kategori;
        $aksesorisId = Kategori::where('nama_kategori', 'Aksesoris')->first()->id_kategori;

        // Create Products - Lemari (Wardrobe)
        $products = [
            // Lemari
            [
                'id_kategori' => $lemariId,
                'nama_produk' => 'Lemari Kayu Kayu Jati',
                'deskripsi' => 'Lemari kayu jati berkualitas tinggi dengan desain klasik dan elegan. Cocok untuk ruang tidur atau ruang keluarga.',
                'harga' => 6180000,
                'stok' => 5,
            ],
            [
                'id_kategori' => $lemariId,
                'nama_produk' => 'Lemari Pintu Kayu Jati',
                'deskripsi' => 'Lemari dengan pintu kayu jati solid. Desain minimalis modern dengan kapasitas penyimpanan besar.',
                'harga' => 6180000,
                'stok' => 3,
            ],
            [
                'id_kategori' => $lemariId,
                'nama_produk' => 'Lemari Bulat Kayu Jati',
                'deskripsi' => 'Lemari dengan desain unik bulat dari kayu jati premium. Cocok untuk sudut ruangan.',
                'harga' => 6240000,
                'stok' => 4,
            ],
            [
                'id_kategori' => $lemariId,
                'nama_produk' => 'Lemari 4 Kayu',
                'deskripsi' => 'Lemari 4 pintu dari kayu jati pilihan. Ruang penyimpanan luas dengan partisi yang rapi.',
                'harga' => 9480000,
                'stok' => 2,
            ],

            // Aksesoris
            [
                'id_kategori' => $aksesorisId,
                'nama_produk' => 'Jem Tangan Kayu Jati',
                'deskripsi' => 'Jam tangan dinding dari kayu jati dengan mekanisme berkualitas. Desain artistik dan fungsional.',
                'harga' => 950000,
                'stok' => 10,
            ],
            [
                'id_kategori' => $aksesorisId,
                'nama_produk' => 'Camrik Gelas',
                'deskripsi' => 'Rak gelas cantik dari kayu jati. Dapat menampung hingga 12 gelas dengan aman.',
                'harga' => 950000,
                'stok' => 8,
            ],
            [
                'id_kategori' => $aksesorisId,
                'nama_produk' => 'Kaos Tangan Kayu Jati',
                'deskripsi' => 'Gantungan baju dari kayu jati solid. Desain modern dengan kapasitas hingga 5 gantungan.',
                'harga' => 205000,
                'stok' => 15,
            ],
            [
                'id_kategori' => $aksesorisId,
                'nama_produk' => 'Gantungan Kayu Jati',
                'deskripsi' => 'Gantungan serbaguna dari kayu jati. Cocok untuk tas, topi, atau aksesoris lainnya.',
                'harga' => 205000,
                'stok' => 12,
            ],

            // Kursi
            [
                'id_kategori' => $kursiId,
                'nama_produk' => 'Kursi Santai Kayu Jati',
                'deskripsi' => 'Kursi santai nyaman dari kayu jati dengan desain ergonomis. Dilengkapi bantalan empuk.',
                'harga' => 1850000,
                'stok' => 6,
            ],
            [
                'id_kategori' => $kursiId,
                'nama_produk' => 'Kursi Modern Kayu Jati',
                'deskripsi' => 'Kursi dengan desain modern minimalis dari kayu jati premium. Cocok untuk ruang tamu.',
                'harga' => 1650000,
                'stok' => 8,
            ],
            [
                'id_kategori' => $kursiId,
                'nama_produk' => 'Kursi Kayu Jati Rodat',
                'deskripsi' => 'Kursi dengan model rodat/bulat dari kayu jati solid. Desain unik dan artistic.',
                'harga' => 1950000,
                'stok' => 5,
            ],
            [
                'id_kategori' => $kursiId,
                'nama_produk' => 'Kursi Kayu Jati Meja',
                'deskripsi' => 'Set kursi makan dari kayu jati dengan finishing halus. Nyaman dan tahan lama.',
                'harga' => 875000,
                'stok' => 10,
            ],
        ];

        foreach ($products as $product) {
            Produk::create($product);
        }
    }
}