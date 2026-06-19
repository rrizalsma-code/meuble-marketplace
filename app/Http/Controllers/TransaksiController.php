<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\TransaksiProduk;
use App\Models\Keranjang;
use App\Models\KeranjangProduk;
use App\Models\Produk;
use App\Models\Pengguna;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;

class TransaksiController extends Controller
{
    /**
     * Display user's transaction history
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Middleware auth.session sudah menangani pengecekan login
        $id_pengguna = Session::get('id_pengguna');

        $transaksi = Transaksi::where('id_pengguna', $id_pengguna)
            ->orderBy('tanggal_transaksi', 'desc')
            ->get();

        return view('user.transaksi', compact('transaksi'));
    }

    /**
     * Show checkout page
     *
     * @return \Illuminate\View\View
     */
    public function checkout()
    {
        // Middleware auth.session sudah menangani pengecekan login
        $id_pengguna = Session::get('id_pengguna');

        $keranjang = Keranjang::where('id_pengguna', $id_pengguna)->first();
        
        if (!$keranjang) {
            return redirect()->route('cart')->with('error', 'Keranjang kosong');
        }

        $items = KeranjangProduk::where('id_keranjang', $keranjang->id_keranjang)
            ->with('produk.kategori')
            ->get();

        if ($items->isEmpty()) {
            return redirect()->route('cart')->with('error', 'Keranjang kosong');
        }

        $total = $items->sum('subtotal');

        // Get user data from session
        $pengguna = Pengguna::findOrFail($id_pengguna);

        return view('user.checkout', compact('items', 'total', 'pengguna'));
    }

    /**
     * Process checkout and create transaction
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        // Middleware auth.session sudah menangani pengecekan login
        $id_pengguna = Session::get('id_pengguna');

        $keranjang = Keranjang::where('id_pengguna', $id_pengguna)->first();
        
        if (!$keranjang) {
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Keranjang kosong'
                ], 400);
            }
            return redirect()->route('cart')->with('error', 'Keranjang kosong');
        }

        $items = KeranjangProduk::where('id_keranjang', $keranjang->id_keranjang)
            ->with('produk')
            ->get();

        if ($items->isEmpty()) {
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Keranjang kosong'
                ], 400);
            }
            return redirect()->route('cart')->with('error', 'Keranjang kosong');
        }

        DB::beginTransaction();

        try {
            // Check stock availability
            foreach ($items as $item) {
                if ($item->produk->stok < $item->jumlah) {
                    DB::rollBack();
                    $errorMessage = 'Stok ' . $item->produk->nama_produk . ' tidak mencukupi';
                    if ($request->wantsJson() || $request->ajax()) {
                        return response()->json([
                            'success' => false,
                            'message' => $errorMessage
                        ], 400);
                    }
                    return back()->with('error', $errorMessage);
                }
            }

            // Calculate total
            $total = $items->sum('subtotal');

            // Create transaction
            $transaksi = Transaksi::create([
                'id_pengguna' => $id_pengguna,
                'total_harga' => $total,
                'status_pembayaran' => 'belum_dibayar',
            ]);

            // Save transaction items and update product stock
            foreach ($items as $item) {
                // Save transaction item
                TransaksiProduk::create([
                    'id_transaksi' => $transaksi->id_transaksi,
                    'id_produk' => $item->id_produk,
                    'jumlah' => $item->jumlah,
                    'harga_satuan' => $item->produk->harga,
                    'subtotal' => $item->subtotal,
                ]);

                // Update product stock
                $produk = $item->produk;
                $produk->stok -= $item->jumlah;
                $produk->save();
            }

            // Clear cart
            KeranjangProduk::where('id_keranjang', $keranjang->id_keranjang)->delete();

            DB::commit();

            // If request is AJAX (from JavaScript), return JSON
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Transaksi berhasil dibuat',
                    'transaksi_id' => $transaksi->id_transaksi
                ]);
            }

            return redirect()->route('transaksi.show', $transaksi->id_transaksi)
                ->with('success', 'Transaksi berhasil dibuat');

        } catch (\Exception $e) {
            DB::rollBack();
            
            // If request is AJAX, return JSON error
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Terjadi kesalahan: ' . $e->getMessage()
                ], 500);
            }
            
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified transaction
     *
     * @param  int  $id
     * @return \Illuminate\View\View
     */
    public function show($id)
    {
        // Middleware auth.session sudah menangani pengecekan login
        $id_pengguna = Session::get('id_pengguna');

        $transaksi = Transaksi::with('transaksiProduk.produk.kategori')
            ->where('id_transaksi', $id)
            ->where('id_pengguna', $id_pengguna)
            ->firstOrFail();

        return view('user.transaksi-detail', compact('transaksi'));
    }

    /**
     * Update payment status (removed - only admin can update)
     *
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function updatePayment($id)
    {
        // This method is kept for compatibility but should not be used
        // Only admin can update payment status
        return back()->with('error', 'Hanya admin yang dapat mengupdate status pembayaran');
    }

    /**
     * Cancel order (user)
     *
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function cancelOrder($id)
    {
        $id_pengguna = Session::get('id_pengguna');

        DB::beginTransaction();

        try {
            $transaksi = Transaksi::with('transaksiProduk.produk')
                ->where('id_transaksi', $id)
                ->where('id_pengguna', $id_pengguna)
                ->firstOrFail();

            // Check if order is already paid
            if ($transaksi->status_pembayaran === 'sudah_dibayar') {
                DB::rollBack();
                return back()->with('error', 'Pesanan yang sudah dibayar tidak dapat dibatalkan');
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

            return redirect()->route('transaksi.index')
                ->with('success', 'Pesanan berhasil dibatalkan dan stok produk telah dikembalikan');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}