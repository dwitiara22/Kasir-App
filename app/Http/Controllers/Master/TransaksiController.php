<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\Anggota;
use App\Models\Kasbon;
use App\Models\Produk;
use App\Models\Transaksi;
use App\Models\TransaksiDetail;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TransaksiController extends Controller
{
    public function index()
    {
        $anggotas = Anggota::orderBy('nama', 'asc')->get();
        return view('master.transaksi.index', compact('anggotas'));
    }

    // Ambil produk berdasarkan Barcode (untuk Scanner)
    public function getProduk($barcode)
    {
        $produk = Produk::where('barcode', $barcode)->where('is_active', true)->first();
        if ($produk) {
            return response()->json($produk);
        }
        return response()->json(['message' => 'Produk tidak ditemukan'], 404);
    }

    // Cari produk berdasarkan Nama (untuk Search Manual)
    public function searchProduk(Request $request)
    {
        $query = $request->get('q');
        $produks = Produk::where('is_active', true)
            ->where(function($q) use ($query) {
                $q->where('nama_produk', 'like', "%$query%")
                  ->orWhere('barcode', 'like', "%$query%");
            })
            ->limit(10)
            ->get();
        return response()->json($produks);
    }

    // Fungsi Baru: Cek Sisa Limit Kasbon Anggota
    public function cekLimit($id)
    {
        // Menghitung total kasbon yang statusnya 'belum_lunas' untuk anggota tersebut
        $total_hutang = Kasbon::where('anggota_id', $id)
            ->where('status', 'belum_lunas')
            ->sum('sisa');

        $limit_maksimal = 5000000; // Rp 5.000.000
        $sisa_limit = $limit_maksimal - $total_hutang;

        return response()->json([
            'total_hutang' => (int)$total_hutang,
            'sisa_limit'   => (int)($sisa_limit < 0 ? 0 : $sisa_limit),
            'limit_awal'   => $limit_maksimal
        ]);
    }

    public function store(Request $request)
    {
        // Decode data keranjang
        $cart = json_decode($request->cart_data);
        if (empty($cart)) {
            return response()->json(['message' => 'Keranjang kosong!'], 400);
        }

        DB::beginTransaction();
        try {
            // 1. Generate Kode Transaksi (Race condition safe count)
            $today = Carbon::now()->format('Ymd');
            $count = Transaksi::whereDate('created_at', Carbon::today())->lockForUpdate()->count() + 1;
            $kode_transaksi = 'TRX-' . $today . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);

            // 2. Hitung Total & Validasi Stok Terlebih Dahulu
            $total = 0;
            foreach ($cart as $item) {
                $produk = Produk::where('id', $item->id)->lockForUpdate()->first();

                if (!$produk) {
                    throw new \Exception("Produk dengan ID {$item->id} tidak ditemukan!");
                }

                if ($produk->stok < $item->qty) {
                    throw new \Exception("Stok produk '{$produk->nama_produk}' tidak mencukupi (Tersisa: {$produk->stok})");
                }

                $total += $item->harga * $item->qty;
            }

            // --- LOGIKA VALIDASI LIMIT KASBON (TAMBAHAN) ---
            if ($request->metode_pembayaran === 'kasbon') {
                if (!$request->anggota_id) {
                    throw new \Exception('Metode Kasbon wajib memilih Nama Anggota!');
                }

                // Ambil total hutang yang sedang berjalan
                $hutang_sekarang = Kasbon::where('anggota_id', $request->anggota_id)
                    ->where('status', 'belum_lunas')
                    ->sum('sisa');

                $limit_maksimal = 5000000;

                if (($hutang_sekarang + $total) > $limit_maksimal) {
                    $sisa = $limit_maksimal - $hutang_sekarang;
                    throw new \Exception("Transaksi Gagal! Total kasbon melebihi limit Rp 5.000.000. Sisa limit anggota: Rp " . number_format($sisa, 0, ',', '.'));
                }
            }
            // -----------------------------------------------

            // 3. Simpan ke Tabel Transaksi
            $kembalian = $request->metode_pembayaran === 'cash' ? ($request->bayar - $total) : 0;

            // Pastikan uang bayar cukup jika metode cash
            if ($request->metode_pembayaran === 'cash' && $request->bayar < $total) {
                throw new \Exception('Uang bayar tidak cukup!');
            }

            $transaksi = Transaksi::create([
                'kode_transaksi'    => $kode_transaksi,
                'tanggal'           => Carbon::now(),
                'anggota_id'        => $request->anggota_id ?: null,
                'user_id'           => Auth::id(),
                'total'             => $total,
                'bayar'             => $request->metode_pembayaran === 'cash' ? $request->bayar : $total,
                'kembalian'         => $kembalian < 0 ? 0 : $kembalian,
                'metode_pembayaran' => $request->metode_pembayaran,
            ]);

            // 4. Simpan Detail & Update Stok
            foreach ($cart as $item) {
                // Simpan detail
                TransaksiDetail::create([
                    'transaksi_id' => $transaksi->id,
                    'produk_id'    => $item->id,
                    'qty'          => $item->qty,
                    'harga'        => $item->harga,
                    'subtotal'     => $item->harga * $item->qty,
                ]);

                // Kurangi Stok Produk
                Produk::where('id', $item->id)->decrement('stok', $item->qty);
            }

            // 5. Logika Kasbon (Simpan ke tabel kasbon)
            if ($request->metode_pembayaran === 'kasbon') {
                Kasbon::create([
                    'anggota_id'   => $request->anggota_id,
                    'transaksi_id' => $transaksi->id,
                    'jumlah'       => $total,
                    'sisa'         => $total,
                    'status'       => 'belum_lunas',
                ]);
            }

            DB::commit();
            return response()->json([
                'status'  => 'success',
                'id'      => $transaksi->id,
                'message' => 'Transaksi berhasil disimpan'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status'  => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function riwayat(Request $request)
    {
        $search = $request->get('search');
        $perPage = $request->get('perPage', 10);
        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');

        $riwayat = Transaksi::with(['anggota', 'user'])
            ->when($startDate, function ($query) use ($startDate, $endDate) {
                if ($endDate) {
                    // Jika kedua tanggal diisi (Rentang Waktu)
                    return $query->whereBetween('tanggal', [$startDate, $endDate]);
                } else {
                    // Jika hanya tanggal mulai diisi (Satu hari saja)
                    return $query->whereDate('tanggal', $startDate);
                }
            })
            ->when(!$startDate, function ($query) {
                // Jika tidak ada filter sama sekali, default HARI INI
                return $query->whereDate('tanggal', now()->toDateString());
            })
            ->when($search, function ($query) use ($search) {
                $query->where('kode_transaksi', 'like', "%{$search}%")
                    ->orWhereHas('anggota', function ($q) use ($search) {
                        $q->where('nama', 'like', "%{$search}%");
                    });
            })
            ->latest()
            ->paginate($perPage)
            ->withQueryString();

        return view('master.transaksi.riwayat', compact('riwayat'));
    }

    public function show($id)
    {
        // Eager loading: memuat transaksi, detail, produk, anggota, dan kasir
        $transaksi = Transaksi::with([
            'details.produk', // Pastikan nama fungsi di Model Transaksi adalah 'details'
            'anggota',        // Pastikan nama fungsi di Model Transaksi adalah 'anggota'
            'user'            // Pastikan nama fungsi di Model Transaksi adalah 'user'
        ])->findOrFail($id);

        return view('master.transaksi.show', compact('transaksi'));
    }

    public function print($id) {
    $transaksi = Transaksi::with(['details.produk', 'anggota', 'user'])->findOrFail($id);
    return view('master.transaksi.print', compact('transaksi'));
}
}
