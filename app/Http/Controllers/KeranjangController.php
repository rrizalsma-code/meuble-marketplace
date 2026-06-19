<?php

namespace App\Http\Controllers;

use App\Models\Keranjang;
use App\Models\KeranjangProduk;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class KeranjangController extends Controller
{
    /**
     * Display the shopping cart
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Middleware auth.session sudah menangani pengecekan login
        $id_pengguna = Session::get('id_pengguna');
        
        $keranjang = Keranjang::where('id_pengguna', $id_pengguna)->first();
        
        if (!$keranjang) {
            $items = collect([]);
            $total = 0;
        } else {
            $items = KeranjangProduk::where('id_keranjang', $keranjang->id_keranjang)
                ->with('produk.kategori')
                ->get();
            $total = $items->sum('subtotal');
        }

        return view('user.cart', compact('items', 'total'));
    }

    /**
     * Add product to cart
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function add(Request $request)
    {
        // Middleware auth.session sudah menangani pengecekan login
        $id_pengguna = Session::get('id_pengguna');

        $request->validate([
            'id_produk' => 'required|exists:produk,id_produk',
            'jumlah' => 'required|integer|min:1',
        ]);

        $produk = Produk::findOrFail($request->id_produk);

        // Get or create cart
        $keranjang = Keranjang::firstOrCreate(
            ['id_pengguna' => $id_pengguna]
        );

        // Check if product already in cart
        $keranjangProduk = KeranjangProduk::where('id_keranjang', $keranjang->id_keranjang)
            ->where('id_produk', $request->id_produk)
            ->first();

        // Calculate total quantity in cart (existing + new)
        $jumlahDiKeranjang = $keranjangProduk ? $keranjangProduk->jumlah : 0;
        $totalJumlah = $jumlahDiKeranjang + $request->jumlah;

        // Check if total quantity exceeds stock
        if ($totalJumlah > $produk->stok) {
            $stokTersedia = $produk->stok - $jumlahDiKeranjang;
            if ($stokTersedia <= 0) {
                return back()->with('error', 'Stok tidak mencukupi. Produk ini sudah ada di keranjang dengan jumlah maksimal.');
            }
            return back()->with('error', "Stok tidak mencukupi. Stok tersedia: {$stokTersedia} unit. Jumlah di keranjang: {$jumlahDiKeranjang} unit.");
        }

        if ($keranjangProduk) {
            // Update existing item
            $keranjangProduk->jumlah = $totalJumlah;
            $keranjangProduk->subtotal = $keranjangProduk->jumlah * $produk->harga;
            $keranjangProduk->save();
        } else {
            // Add new item
            KeranjangProduk::create([
                'id_keranjang' => $keranjang->id_keranjang,
                'id_produk' => $request->id_produk,
                'jumlah' => $request->jumlah,
                'subtotal' => $request->jumlah * $produk->harga,
            ]);
        }

        // Return with success message and option to go to cart
        return back()->with('success', 'Produk berhasil ditambahkan ke keranjang')->with('show_cart_link', true);
    }

    /**
     * Update cart item quantity
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'jumlah' => 'required|integer|min:1',
        ]);

        $keranjangProduk = KeranjangProduk::findOrFail($id);
        $produk = $keranjangProduk->produk;

        // Check stock - ensure quantity doesn't exceed available stock
        if ($produk->stok < $request->jumlah) {
            $maxAllowed = $produk->stok;
            return back()->with('error', "Stok tidak mencukupi. Stok tersedia: {$maxAllowed} unit.");
        }

        $keranjangProduk->jumlah = $request->jumlah;
        $keranjangProduk->subtotal = $request->jumlah * $produk->harga;
        $keranjangProduk->save();

        return back()->with('success', 'Keranjang berhasil diupdate');
    }

    /**
     * Remove item from cart
     *
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function remove($id)
    {
        $keranjangProduk = KeranjangProduk::findOrFail($id);
        $keranjangProduk->delete();

        return back()->with('success', 'Produk berhasil dihapus dari keranjang');
    }

    /**
     * Clear all items from cart
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function clear()
    {
        // Middleware auth.session sudah menangani pengecekan login
        $id_pengguna = Session::get('id_pengguna');

        $keranjang = Keranjang::where('id_pengguna', $id_pengguna)->first();
        
        if ($keranjang) {
            KeranjangProduk::where('id_keranjang', $keranjang->id_keranjang)->delete();
        }

        return back()->with('success', 'Keranjang berhasil dikosongkan');
    }
}