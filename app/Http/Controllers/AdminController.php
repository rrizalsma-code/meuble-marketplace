<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Kategori;
use App\Models\Transaksi;
use App\Models\Pengguna;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    // Dashboard
    public function dashboard()
    {
        $totalProduk = Produk::count();
        $pesananBaru = Transaksi::where('status_pembayaran', 'belum_dibayar')->count();
        $totalPengguna = Pengguna::where('role', 'user')->count();
        $totalPendapatan = Transaksi::where('status_pembayaran', 'sudah_dibayar')->sum('total_harga');
        $recentOrders = Transaksi::with('pengguna')
            ->orderBy('tanggal_transaksi', 'desc')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalProduk',
            'pesananBaru',
            'totalPengguna',
            'totalPendapatan',
            'recentOrders'
        ));
    }

    // ==================== PRODUCTS ====================
    
    public function products()
    {
        $products = Produk::with('kategori')->paginate(10);
        $categories = Kategori::all();
        
        return view('admin.products', compact('products', 'categories'));
    }

    public function getProductData($id)
    {
        $product = Produk::findOrFail($id);
        
        return response()->json([
            'id' => $product->id_produk,
            'nama_produk' => $product->nama_produk,
            'id_kategori' => $product->id_kategori,
            'harga' => $product->harga,
            'stok' => $product->stok,
            'deskripsi' => $product->deskripsi,
            'url_gambar' => $product->url_gambar
        ]);
    }

    public function storeProduct(Request $request)
    {
        $request->validate([
            'nama_produk' => 'required|string|max:150',
            'id_kategori' => 'required|exists:kategori,id_kategori',
            'harga' => 'required|numeric|min:0|max:9999999999.99',
            'stok' => 'required|integer|min:0',
            'deskripsi' => 'nullable|string',
            'url_gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ], [
            'harga.max' => 'Harga maksimal adalah Rp 9.999.999.999,99',
            'harga.numeric' => 'Harga harus berupa angka',
            'harga.min' => 'Harga tidak boleh negatif'
        ]);

        $data = $request->except('url_gambar');

        // Upload gambar jika ada
        if ($request->hasFile('url_gambar')) {
            $file = $request->file('url_gambar');
            $filename = time() . '_' . $file->getClientOriginalName();
            
            // Pastikan folder produk ada
            $produkPath = public_path('images/produk');
            if (!file_exists($produkPath)) {
                mkdir($produkPath, 0755, true);
            }
            
            // Pindahkan file ke public/images/produk
            $file->move($produkPath, $filename);
            $data['url_gambar'] = 'images/produk/' . $filename;
        }

        Produk::create($data);

        return redirect()->route('admin.products')->with('success', 'Produk berhasil ditambahkan');
    }

    public function updateProduct(Request $request, $id)
    {
        $product = Produk::findOrFail($id);

        $request->validate([
            'nama_produk' => 'required|string|max:150',
            'id_kategori' => 'required|exists:kategori,id_kategori',
            'harga' => 'required|numeric|min:0|max:9999999999.99',
            'stok' => 'required|integer|min:0',
            'deskripsi' => 'nullable|string',
            'url_gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ], [
            'harga.max' => 'Harga maksimal adalah Rp 9.999.999.999,99',
            'harga.numeric' => 'Harga harus berupa angka',
            'harga.min' => 'Harga tidak boleh negatif'
        ]);

        $data = $request->except('url_gambar');

        // Upload gambar baru jika ada
        if ($request->hasFile('url_gambar')) {
            // Hapus gambar lama
            if ($product->url_gambar) {
                $oldImagePath = public_path($product->url_gambar);
                if (file_exists($oldImagePath)) {
                    unlink($oldImagePath);
                }
            }

            $file = $request->file('url_gambar');
            $filename = time() . '_' . $file->getClientOriginalName();
            
            // Pastikan folder produk ada
            $produkPath = public_path('images/produk');
            if (!file_exists($produkPath)) {
                mkdir($produkPath, 0755, true);
            }
            
            // Pindahkan file ke public/images/produk
            $file->move($produkPath, $filename);
            $data['url_gambar'] = 'images/produk/' . $filename;
        }

        $product->update($data);

        return redirect()->route('admin.products')->with('success', 'Produk berhasil diupdate');
    }

    public function deleteProduct($id)
    {
        $product = Produk::findOrFail($id);

        // Hapus gambar jika ada
        if ($product->url_gambar) {
            $imagePath = public_path($product->url_gambar);
            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
        }

        $product->delete();

        return redirect()->route('admin.products')->with('success', 'Produk berhasil dihapus');
    }

    // ==================== CATEGORIES ====================
    
    public function categories()
    {
        $categories = Kategori::withCount('produk')->get();
        
        return view('admin.categories', compact('categories'));
    }

    public function storeCategory(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:100|unique:kategori,nama_kategori'
        ]);

        Kategori::create($request->all());

        return redirect()->route('admin.categories')->with('success', 'Kategori berhasil ditambahkan');
    }

    public function updateCategory(Request $request, $id)
    {
        $category = Kategori::findOrFail($id);

        $request->validate([
            'nama_kategori' => 'required|string|max:100|unique:kategori,nama_kategori,' . $id . ',id_kategori'
        ]);

        $category->update($request->all());

        return redirect()->route('admin.categories')->with('success', 'Kategori berhasil diupdate');
    }

    public function deleteCategory($id)
    {
        $category = Kategori::findOrFail($id);

        // Cek apakah kategori masih digunakan
        if ($category->produk()->count() > 0) {
            return redirect()->route('admin.categories')
                ->with('error', 'Kategori tidak bisa dihapus karena masih digunakan oleh produk');
        }

        $category->delete();

        return redirect()->route('admin.categories')->with('success', 'Kategori berhasil dihapus');
    }

    // ==================== ORDERS ====================
    
    public function orders()
    {
        $orders = Transaksi::with('pengguna')
            ->where('status_pembayaran', 'belum_dibayar')
            ->orderBy('tanggal_transaksi', 'desc')
            ->paginate(15);
        
        return view('admin.orders', compact('orders'));
    }

    public function markAsPaid($id)
    {
        $transaction = Transaksi::findOrFail($id);
        $transaction->update([
            'status_pembayaran' => 'sudah_dibayar'
        ]);

        return redirect()->route('admin.orders')->with('success', 'Pesanan berhasil ditandai sebagai lunas');
    }

    public function getOrderDetail($id)
    {
        $order = Transaksi::with(['pengguna', 'transaksiProduk.produk.kategori'])
            ->findOrFail($id);

        $tanggal = is_string($order->tanggal_transaksi) 
            ? \Carbon\Carbon::parse($order->tanggal_transaksi) 
            : $order->tanggal_transaksi;

        $items = $order->transaksiProduk->map(function ($item) {
            $url_gambar = null;
            if ($item->produk->url_gambar) {
                $url_gambar = asset($item->produk->url_gambar);
            }
            
            return [
                'id_produk' => $item->id_produk,
                'nama_produk' => $item->produk->nama_produk,
                'kategori' => $item->produk->kategori->nama_kategori ?? '-',
                'jumlah' => $item->jumlah,
                'harga_satuan' => number_format($item->harga_satuan, 0, ',', '.'),
                'subtotal' => number_format($item->subtotal, 0, ',', '.'),
                'url_gambar' => $url_gambar,
            ];
        });

        return response()->json([
            'success' => true,
            'order' => [
                'id_transaksi' => $order->id_transaksi,
                'pengguna' => [
                    'nama' => $order->pengguna->nama,
                    'email' => $order->pengguna->email,
                    'no_hp' => $order->pengguna->no_hp ?? '-',
                ],
                'total_harga' => number_format($order->total_harga, 0, ',', '.'),
                'status_pembayaran' => $order->status_pembayaran,
                'tanggal_transaksi' => $tanggal->format('d M Y, H:i'),
                'tanggal_formatted' => [
                    'date' => $tanggal->format('d M Y'),
                    'time' => $tanggal->format('H:i'),
                ],
                'items' => $items
            ]
        ]);
    }

    public function cancelOrder($id)
    {
        DB::beginTransaction();

        try {
            $transaksi = Transaksi::with('transaksiProduk.produk')
                ->findOrFail($id);

            // Check if order is already paid
            if ($transaksi->status_pembayaran === 'sudah_dibayar') {
                return response()->json([
                    'success' => false,
                    'message' => 'Pesanan yang sudah dibayar tidak dapat dibatalkan'
                ], 400);
            }

            // Return stock for each product
            foreach ($transaksi->transaksiProduk as $item) {
                $produk = $item->produk;
                $produk->stok += $item->jumlah;
                $produk->save();
            }

            // Delete transaction and its items (cascade will handle transaksi_produk)
            $transaksi->delete();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Pesanan berhasil dibatalkan dan stok produk telah dikembalikan'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    // ==================== HISTORY ====================
    
    public function history()
    {
        $history = Transaksi::with('pengguna')
            ->where('status_pembayaran', 'sudah_dibayar')
            ->orderBy('tanggal_transaksi', 'desc')
            ->paginate(20);
        
        return view('admin.history', compact('history'));
    }
}