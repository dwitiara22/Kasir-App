<?php

namespace App\Http\Controllers\Master;
use App\Http\Controllers\Controller;
use App\Models\KategoriProduk;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Exports\ProdukExport;
use App\Imports\ProdukImport;
use Maatwebsite\Excel\Facades\Excel;

class ProdukController extends Controller
{
    public function index(Request $request)
    {
        $query = Produk::query();

        // 1. Logika Pencarian (Search)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama_produk', 'like', "%{$search}%")
                  ->orWhere('barcode', 'like', "%{$search}%");
            });
        }

        // 2. Ambil data dengan Pagination (Data bertambah otomatis tertampung di sini)
        // latest() memastikan produk terbaru yang baru ditambah muncul di atas
        $produks = $query->latest()->paginate(10);

        // 3. Kalkulasi Statistik (Menghitung seluruh produk di database)
        // Kita gunakan DB::raw agar kalkulasi dilakukan oleh database (lebih cepat)
        $totalModal    = Produk::sum(DB::raw('stok * harga_beli'));
        $potensiOmzet  = Produk::sum(DB::raw('stok * harga_jual'));
        $potensiMargin = $potensiOmzet - $totalModal;

        return view('master.produk.index', compact(
            'produks',
            'totalModal',
            'potensiOmzet',
            'potensiMargin'
        ));
    }

    public function create()
    {
        // Ambil data kategori untuk isi dropdown di form tambah
        $kategoris = KategoriProduk::all();
        return view('master.produk.create', compact('kategoris'));
    }

    public function edit($id)
    {
        $produk = Produk::findOrFail($id);
        $kategoris = KategoriProduk::all();
        return view('master.produk.edit', compact('produk', 'kategoris'));
    }

    public function store(Request $request)
    {
        // 1. Validasi Input
        $request->validate([
            'nama_produk' => 'required|string|max:255',
            'barcode'     => 'required|string|unique:produks,barcode',
            'harga_beli'  => 'required|numeric|min:0',
            'harga_jual'  => 'required|numeric|min:0',
            'stok_awal'   => 'required|integer|min:0',
            'kategori_id' => 'nullable|exists:kategori_produks,id',
            'satuan'      => 'nullable|string|max:50',
        ]);

        try {
            // 2. Simpan ke Database
            Produk::create([
                'nama_produk' => $request->nama_produk,
                'barcode'     => $request->barcode,
                'kategori_id' => $request->kategori_id,
                'satuan'      => $request->satuan ?? 'pcs',
                'harga_beli'  => $request->harga_beli,
                'harga_jual'  => $request->harga_jual,
                'stok_awal'   => $request->stok_awal,
                'stok'        => $request->stok_awal, // Stok saat ini mengikuti stok awal
                'min_stok'    => $request->min_stok ?? 5,
                'is_active'   => true,
            ]);

            return redirect()->route('master.produk.index')
                             ->with('success', 'Produk ' . $request->nama_produk . ' berhasil ditambahkan!');

        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_produk' => 'required|string|max:255',
            'barcode'     => 'required|string|unique:produks,barcode,' . $id,
            'harga_beli'  => 'required|numeric|min:0',
            'harga_jual'  => 'required|numeric|gt:harga_beli', // Harga jual harus lebih tinggi dari modal
            'satuan'      => 'required|string',
            'min_stok'    => 'required|numeric|min:0',
        ], [
            'harga_jual.gt' => 'Harga jual harus lebih besar dari harga modal (laba tidak boleh minus/nol).',
        ]);

        $produk = Produk::findOrFail($id);

        // Update data kecuali stok (stok dijaga agar tetap sesuai database)
        $produk->update([
            'nama_produk' => $request->nama_produk,
            'barcode'     => $request->barcode,
            'kategori_id' => $request->kategori_id,
            'harga_beli'  => $request->harga_beli,
            'harga_jual'  => $request->harga_jual,
            'satuan'      => $request->satuan,
            'min_stok'    => $request->min_stok,
        ]);

        return redirect()->route('master.produk.index')->with('success', 'Data produk berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $produk = Produk::findOrFail($id);
        $produk->delete();

        return redirect()->route('master.produk.index')
                         ->with('success', 'Produk berhasil dihapus dari sistem.');
    }
    public function addStock(Request $request, $id)
    {
        // 1. Validasi input
        $request->validate([
            'jumlah_tambah' => 'required|integer|min:1',
        ], [
            'jumlah_tambah.required' => 'Jumlah tambahan stok wajib diisi.',
            'jumlah_tambah.integer'  => 'Input harus berupa angka.',
            'jumlah_tambah.min'      => 'Minimal penambahan adalah 1.',
        ]);

        try {
            // 2. Cari produk berdasarkan ID
            $produk = Produk::findOrFail($id);

            // 3. Logika penambahan stok
            // Kita gunakan $produk->stok += $value agar lebih clean
            $produk->stok += $request->jumlah_tambah;
            $produk->save();

            // 4. Return kembali dengan feedback yang detail
            return redirect()->back()->with('success', "Stok {$produk->nama_produk} berhasil ditambah sebanyak {$request->jumlah_tambah} {$produk->satuan}. Total stok sekarang: {$produk->stok} {$produk->satuan}.");

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return redirect()->back()->with('error', 'Gagal menambah stok: Produk tidak ditemukan.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan sistem: ' . $e->getMessage());
        }
    }

    // Method untuk Export
    public function export() 
    {
        return Excel::download(new ProdukExport, 'data-produk.xlsx');
    }

    // Method untuk Import
    public function import(Request $request) 
    {
        $request->validate(['file' => 'required|mimes:xlsx,xls,csv']);

        try {
            $import = new \App\Imports\ProdukImport;
            \Maatwebsite\Excel\Facades\Excel::import($import, $request->file('file'));
            
            if ($import->newCount == 0) {
                return back()->with('error', 'Gagal! Semua Barcode Sudah Terdaftar');
            }

            $pesanBase = $import->newCount . " Data Baru Berhasil Ditambahkan.";

             // 1. JIKA TIDAK ADA DATA BARU (Semua barcode sudah ada)
                if ($import->newCount == 0) {
                    return back()->with('error', 'Gagal Import! Data Sudah Terdaftar.');
                }

                $pesanBase = $import->newCount . " data baru berhasil ditambahkan.";

            // 2. JIKA ADA DATA BARU TAPI ADA YANG TIDAK LENGKAP
                if (count($import->incompleteRows) > 0) {
                    $listIncomplete = implode(", ", $import->incompleteRows);
                    return back()->with('error', $pesanBase . " Namun ada kolom kosong di: " . $listIncomplete);
                }

            // 3. JIKA SEMUA DATA BARU & LENGKAP
                return back()->with('success', "Sukses! " . $pesanBase);

            } catch (\Throwable $e) {
                return back()->with('error', 'Kesalahan sistem: ' . $e->getMessage());
            }
        }

    public function kategori() 
    {
    return $this->belongsTo(KategoriProduk::class, 'kategori_id');
    }


}
