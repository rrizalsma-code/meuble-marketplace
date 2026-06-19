<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Kategori;
use App\Models\TransaksiProduk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class ProdukController extends Controller
{
    /**
     * Display a listing of products (catalog page)
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        $sort = $request->get('sort', 'terbaru');
        $kategori = Kategori::all();
        $selectedKategori = null;
        
        $query = Produk::with('kategori');
        
        // Apply sorting
        switch ($sort) {
            case 'terbaru':
                $query->orderBy('tanggal_ditambahkan', 'desc');
                break;
                
            case 'termurah':
                $query->orderBy('harga', 'asc');
                break;
                
            case 'termahal':
                $query->orderBy('harga', 'desc');
                break;
                
            case 'terlaris':
                // Calculate total sold in last 5 months
                $fiveMonthsAgo = now()->subMonths(5);
                
                $query->leftJoin('transaksi_produk', 'produk.id_produk', '=', 'transaksi_produk.id_produk')
                    ->leftJoin('transaksi', function($join) use ($fiveMonthsAgo) {
                        $join->on('transaksi_produk.id_transaksi', '=', 'transaksi.id_transaksi')
                             ->where('transaksi.tanggal_transaksi', '>=', $fiveMonthsAgo);
                    })
                    ->select('produk.*', 
                        DB::raw('COALESCE(SUM(transaksi_produk.jumlah), 0) as total_terjual'))
                    ->groupBy('produk.id_produk', 'produk.id_kategori', 'produk.nama_produk', 'produk.deskripsi', 'produk.harga', 'produk.stok', 'produk.url_gambar', 'produk.tanggal_ditambahkan')
                    ->orderBy('total_terjual', 'desc')
                    ->orderBy('produk.tanggal_ditambahkan', 'desc');
                break;
                
            default:
                $query->orderBy('tanggal_ditambahkan', 'desc');
        }
        
        $produk = $query->paginate(12)->withQueryString();
        
        return view('user.catalog', compact('produk', 'kategori', 'selectedKategori', 'sort'));
    }

    /**
     * Show the form for creating a new product
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        $kategori = Kategori::all();
        return view('produk.create', compact('kategori'));
    }

    /**
     * Store a newly created product in database
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $request->validate([
            'id_kategori' => 'required|exists:kategori,id_kategori',
            'nama_produk' => 'required|string|max:150',
            'deskripsi' => 'nullable|string',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'url_gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->except('url_gambar');

        if ($request->hasFile('url_gambar')) {
            $file = $request->file('url_gambar');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images/produk'), $filename);
            $data['url_gambar'] = 'images/produk/' . $filename;
        }

        Produk::create($data);

        return redirect()->route('produk.index')
            ->with('success', 'Produk berhasil ditambahkan');
    }

    /**
     * Display the specified product
     *
     * @param  int  $id
     * @return \Illuminate\View\View
     */
    public function show($id)
    {
        $produk = Produk::with('kategori')->findOrFail($id);
        return view('user.produk-detail', compact('produk'));
    }

    /**
     * Show the form for editing the specified product
     *
     * @param  int  $id
     * @return \Illuminate\View\View
     */
    public function edit($id)
    {
        $produk = Produk::findOrFail($id);
        $kategori = Kategori::all();
        return view('produk.edit', compact('produk', 'kategori'));
    }

    /**
     * Update the specified product in database
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'id_kategori' => 'required|exists:kategori,id_kategori',
            'nama_produk' => 'required|string|max:150',
            'deskripsi' => 'nullable|string',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'url_gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $produk = Produk::findOrFail($id);
        $data = $request->except('url_gambar');

        if ($request->hasFile('url_gambar')) {
            // Delete old image if exists
            if ($produk->url_gambar && file_exists(public_path($produk->url_gambar))) {
                unlink(public_path($produk->url_gambar));
            }

            $file = $request->file('url_gambar');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images/produk'), $filename);
            $data['url_gambar'] = 'images/produk/' . $filename;
        }

        $produk->update($data);

        return redirect()->route('produk.index')
            ->with('success', 'Produk berhasil diupdate');
    }

    /**
     * Remove the specified product from database
     *
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy($id)
    {
        $produk = Produk::findOrFail($id);

        // Delete image if exists
        if ($produk->url_gambar && file_exists(public_path($produk->url_gambar))) {
            unlink(public_path($produk->url_gambar));
        }

        $produk->delete();

        return redirect()->route('produk.index')
            ->with('success', 'Produk berhasil dihapus');
    }

    /**
     * Filter products by category
     *
     * @param  int  $kategori_id
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View
     */
    public function filterByKategori($kategori_id, Request $request)
    {
        $sort = $request->get('sort', 'terbaru');
        $kategori = Kategori::all();
        $selectedKategori = Kategori::findOrFail($kategori_id);
        
        $query = Produk::with('kategori')->where('id_kategori', $kategori_id);
        
        // Apply sorting
        switch ($sort) {
            case 'terbaru':
                $query->orderBy('tanggal_ditambahkan', 'desc');
                break;
                
            case 'termurah':
                $query->orderBy('harga', 'asc');
                break;
                
            case 'termahal':
                $query->orderBy('harga', 'desc');
                break;
                
            case 'terlaris':
                // Calculate total sold in last 5 months
                $fiveMonthsAgo = now()->subMonths(5);
                
                $query->leftJoin('transaksi_produk', 'produk.id_produk', '=', 'transaksi_produk.id_produk')
                    ->leftJoin('transaksi', function($join) use ($fiveMonthsAgo) {
                        $join->on('transaksi_produk.id_transaksi', '=', 'transaksi.id_transaksi')
                             ->where('transaksi.tanggal_transaksi', '>=', $fiveMonthsAgo);
                    })
                    ->select('produk.*', 
                        DB::raw('COALESCE(SUM(transaksi_produk.jumlah), 0) as total_terjual'))
                    ->where('produk.id_kategori', $kategori_id)
                    ->groupBy('produk.id_produk', 'produk.id_kategori', 'produk.nama_produk', 'produk.deskripsi', 'produk.harga', 'produk.stok', 'produk.url_gambar', 'produk.tanggal_ditambahkan')
                    ->orderBy('total_terjual', 'desc')
                    ->orderBy('produk.tanggal_ditambahkan', 'desc');
                break;
                
            default:
                $query->orderBy('tanggal_ditambahkan', 'desc');
        }
        
        $produk = $query->paginate(12)->withQueryString();

        return view('user.catalog', compact('produk', 'kategori', 'selectedKategori', 'sort'));
    }
}