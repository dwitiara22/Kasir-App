<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi;
use App\Models\TransaksiDetail;
use App\Models\Anggota;
use App\Models\Kasbon;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // 1. Filter Tanggal (Default: Hari Ini)
        $tanggalInput = $request->get('tanggal', Carbon::today()->toDateString());
        $start = Carbon::parse($tanggalInput)->startOfDay();
        $end = Carbon::parse($tanggalInput)->endOfDay();

        // 2. Statistik Utama (Harian sesuai filter)
        $queryHarian = Transaksi::whereBetween('tanggal', [$start, $end]);

        $totalPenjualan = (clone $queryHarian)->sum('total');
        $jumlahTransaksi = (clone $queryHarian)->count();

        // PEMISAHAN METODE PEMBAYARAN
        $totalTunai = (clone $queryHarian)->where('metode_pembayaran', 'cash')->sum('total');
        $totalQRIS = (clone $queryHarian)->where('metode_pembayaran', 'qris')->sum('total');
        $totalTransfer = (clone $queryHarian)->where('metode_pembayaran', 'transfer')->sum('total');
        $totalKasbonHarian = (clone $queryHarian)->where('metode_pembayaran', 'kasbon')->sum('total');

        $details = TransaksiDetail::whereHas('transaksi', function($q) use ($start, $end) {
            $q->whereBetween('tanggal', [$start, $end]);
        })->with('produk')->get();

        $totalModal = $details->sum(fn($d) => $d->qty * ($d->produk->harga_beli ?? 0));
        $totalKeuntungan = $totalPenjualan - $totalModal;

        // 3. Statistik Akumulatif
        $totalKasbonAktif = Kasbon::where('status', 'belum_lunas')->sum('sisa');
        $totalAnggota = Anggota::count();

        // 4. Data List Transaksi Terakhir
        $transaksiTerakhir = Transaksi::with(['anggota', 'user'])
            ->whereBetween('tanggal', [$start, $end])
            ->latest()
            ->take(10)->get();

        // --- PERBAIKAN DI SINI: Query Top Piutang ---
        // Kita mengambil data dari tabel 'kasbons' yang dijumlahkan per anggota
        $topHutang = Anggota::withSum(['kasbons as saldo_kasbon' => function ($query) {
                $query->where('status', 'belum_lunas');
            }], 'sisa')
            ->having('saldo_kasbon', '>', 0)
            ->orderBy('saldo_kasbon', 'desc')
            ->take(5)
            ->get();

        // 5. DATA GRAFIK (Bulanan dalam Tahun Ini)
        $currentYear = Carbon::now()->year;
        $grafikBulanan = Transaksi::select(
                DB::raw('MONTH(tanggal) as bulan'),
                DB::raw('SUM(total) as total')
            )
            ->whereYear('tanggal', $currentYear)
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->pluck('total', 'bulan')->toArray();

        $dataGrafik = [];
        for ($i = 1; $i <= 12; $i++) {
            $dataGrafik[] = $grafikBulanan[$i] ?? 0;
        }

        // 6. DATA GRAFIK (Tahunan - 5 Tahun Terakhir)
        $grafikTahunan = Transaksi::select(
                DB::raw('YEAR(tanggal) as tahun'),
                DB::raw('SUM(total) as total')
            )
            ->groupBy('tahun')
            ->orderBy('tahun', 'asc')
            ->take(5)->get();

        return view('dashboard', compact(
            'totalPenjualan', 'jumlahTransaksi', 'totalModal', 'totalKeuntungan',
            'totalKasbonAktif', 'totalAnggota', 'transaksiTerakhir', 'topHutang',
            'tanggalInput', 'dataGrafik', 'grafikTahunan',
            'totalTunai', 'totalQRIS', 'totalTransfer', 'totalKasbonHarian'
        ));
    }
}
