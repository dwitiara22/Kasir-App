<?php

namespace App\Http\Controllers;

use App\Exports\RekapLaporanExport;
use App\Http\Controllers\Controller;
use App\Models\Kasbon;
use App\Models\PembayaranKasbon;
use App\Models\Transaksi;
use App\Models\TransaksiDetail;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $start_date = $request->start_date ?? now()->startOfMonth()->format('Y-m-d');
        $end_date = $request->end_date ?? now()->format('Y-m-d');

        // Query Dasar Transaksi untuk Tabel
        $query = Transaksi::with(['user', 'details.produk'])
                    ->whereBetween('tanggal', [$start_date, $end_date]);

        if ($request->search) {
            $query->where(function($q) use ($request) {
                $q->where('kode_transaksi', 'like', '%' . $request->search . '%')
                  ->orWhereHas('user', function($userQuery) use ($request) {
                      $userQuery->where('name', 'like', '%' . $request->search . '%');
                  });
            });
        }

        $transaksis = $query->latest()->paginate(20);

        // --- PERHITUNGAN STATISTIK ---

        // 1. TOTAL OMZET (Semua transaksi)
        $total_omzet = Transaksi::whereBetween('tanggal', [$start_date, $end_date])->sum('total');

        // 2. BREAKDOWN PENDAPATAN BERDASARKAN METODE
        $total_cash = Transaksi::whereBetween('tanggal', [$start_date, $end_date])
                        ->where('metode_pembayaran', 'cash')->sum('total');

        $total_transfer = Transaksi::whereBetween('tanggal', [$start_date, $end_date])
                        ->where('metode_pembayaran', 'transfer')->sum('total');

        $total_qris = Transaksi::whereBetween('tanggal', [$start_date, $end_date])
                        ->where('metode_pembayaran', 'qris')->sum('total');

        $total_kasbon_baru = Transaksi::whereBetween('tanggal', [$start_date, $end_date])
                        ->where('metode_pembayaran', 'kasbon')->sum('total');

        // 3. CICILAN KASBON (Uang masuk dari penagihan piutang)
        $cicilan_masuk = PembayaranKasbon::whereBetween('tanggal_bayar', [$start_date, $end_date])
                            ->sum('jumlah_bayar');

        // 4. TOTAL UANG MASUK (Real Cash/Bank yang diterima periode ini)
        $total_uang_masuk = $total_cash + $total_transfer + $total_qris + $cicilan_masuk;

        // 5. KASBON PENDING (Hutang yang masih belum lunas sampai detik ini)
        $total_kasbon_pending = Kasbon::where('status', 'belum_lunas')->sum('sisa');

        // 6. ESTIMASI KEUNTUNGAN
        $total_keuntungan = 0;
        $all_details = TransaksiDetail::whereHas('transaksi', function($q) use ($start_date, $end_date) {
                            $q->whereBetween('tanggal', [$start_date, $end_date]);
                        })->get();

        foreach ($all_details as $detail) {
            $modal = $detail->produk->harga_beli * $detail->qty;
            $keuntungan_per_item = $detail->subtotal - $modal;
            $total_keuntungan += $keuntungan_per_item;
        }

        return view('laporan.rekap', compact(
            'transaksis', 'start_date', 'end_date',
            'total_omzet', 'total_uang_masuk', 'total_kasbon_pending', 'total_keuntungan',
            'total_cash', 'total_transfer', 'total_qris', 'total_kasbon_baru', 'cicilan_masuk'
        ));
    }

    public function export(Request $request)
    {
        // 1. Ambil input tanggal atau set default jika kosong
        $start_date = $request->start_date ?? date('Y-m-01');
        $end_date = $request->end_date ?? date('Y-m-d');
        $search = $request->search;

        // 2. Bangun query data
        $query = Transaksi::with(['anggota', 'user']);

        // Filter berdasarkan rentang tanggal
        if ($start_date && $end_date) {
            $query->whereDate('tanggal', '>=', $start_date)
                ->whereDate('tanggal', '<=', $end_date);
        }

        // Filter berdasarkan pencarian (kode, kasir, atau anggota)
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('kode_transaksi', 'like', "%$search%")
                    ->orWhereHas('user', function($u) use ($search) {
                        $u->where('name', 'like', "%$search%");
                    })
                    ->orWhereHas('anggota', function($a) use ($search) {
                        $a->where('nama', 'like', "%$search%");
                    });
            });
        }

        // 3. Ambil data hasil filter
        $data = $query->get();

        // 4. Validasi jika data kosong
        if ($data->isEmpty()) {
            return back()->with('error', 'Tidak ada data untuk diexport pada periode ini.');
        }

        /** * 5. Eksekusi Download
         * Pastikan mengirimkan 3 parameter: ($data, $start_date, $end_date)
         * Ini harus sesuai dengan __construct di file RekapLaporanExport.php
         */
        $nama_file = 'laporan_keuangan_' . $start_date . '_sd_' . $end_date . '.xlsx';

        return Excel::download(
            new RekapLaporanExport($data, $start_date, $end_date),
            $nama_file
        );
    }
}
