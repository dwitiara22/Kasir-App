<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\Anggota;
use App\Models\Kasbon;
use App\Models\Transaksi;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AnggotaController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $anggotas = Anggota::query()
            // Menggunakan 'jumlah' sesuai dengan migration tabel kasbons Anda
            // Kita hitung dari sisa (hutang yang belum dibayar)
            ->withSum(['kasbons as total_piutang' => function ($query) {
                $query->where('status', '!=', 'lunas');
            }], 'sisa')
            ->when($search, function ($query) use ($search) {
                $query->where(function($q) use ($search) {
                    $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('no_anggota', 'like', "%{$search}%")
                    ->orWhere('nik', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('master.anggota.index', compact('anggotas'));
    }

    public function create() {
        $activePage = 'master.anggota';
        return view('master.anggota.create', compact('activePage'));
    }

    public function store(Request $request) {
        $request->validate([
            'no_anggota' => 'required|unique:anggotas,no_anggota',
            'nama'       => 'required',
            'nik'        => 'nullable|digits:16|unique:anggotas,nik',
            'no_hp'      => 'nullable|numeric',
        ]);

        // Karena sudah ada $fillable di model, ini akan bekerja sekarang
        Anggota::create($request->all());

        // Pastikan nama route sesuai dengan yang ada di web.php (master.anggota.index)
        return redirect()->route('master.anggota.index')->with('success', 'Anggota berhasil ditambahkan!');
    }

    public function edit(Anggota $anggota)
    {

        $activePage = 'master.anggota';

        // Pastikan mengirimkan variabel 'anggota'
        return view('master.anggota.edit', compact('anggota', 'activePage'));
    }

    public function update(Request $request, Anggota $anggota) {
        $request->validate([
            'no_anggota' => 'required|unique:anggotas,no_anggota,' . $anggota->id,
            'nama'       => 'required',
            'nik'        => 'nullable|digits:16|unique:anggotas,nik,' . $anggota->id,
        ]);

        $anggota->update($request->all());

        return redirect()->route('master.anggota.index')->with('success', 'Data anggota berhasil diperbarui!');
    }

     public function destroy($id)
    {
        $anggota = Anggota::findOrFail($id);

        // Proteksi: Cek apakah masih ada hutang sebelum dihapus
        $sisaHutang = $anggota->kasbons()->where('status', 'belum_lunas')->sum('sisa');

        if ($sisaHutang > 0) {
            return back()->with('error', 'Anggota tidak bisa dihapus karena masih memiliki hutang kasbon!');
        }

        $anggota->delete();
        return redirect()->route('master.anggota.index')->with('success', 'Data anggota berhasil dihapus.');
    }

    public function show(Request $request, $id)
    {
        $anggota = Anggota::findOrFail($id);

        // Mulai query transaksi milik anggota ini
        $query = $anggota->transaksis()->latest();

        // Filter Tanggal
        if ($request->start_date && $request->end_date) {
            $query->whereBetween('created_at', [$request->start_date . ' 00:00:00', $request->end_date . ' 23:59:59']);
        } elseif ($request->start_date) {
            $query->whereDate('created_at', $request->start_date);
        }

        // Ambil data dengan pagination agar ada nomor urut yang benar
        $transaksis = $query->paginate($request->perPage ?? 10)->withQueryString();

        // Statistik tetap dihitung dari total keseluruhan (tanpa filter tanggal untuk summary)
        $totalBelanja = $anggota->transaksis()->count();
        $totalNominalBelanja = $anggota->transaksis()->sum('total');
        $totalKasbon = $anggota->kasbons()->count();
        $sisaHutang = $anggota->kasbons()->where('status', 'belum_lunas')->sum('sisa');

        return view('master.anggota.show', compact(
            'anggota', 'transaksis', 'totalBelanja',
            'totalNominalBelanja', 'totalKasbon', 'sisaHutang'
        ));
    }
    public function bayarSemuaHutang(Request $request, $id)
    {
        $request->validate([
            'jumlah_bayar' => 'required|numeric|min:1',
        ]);

        $anggota = Anggota::findOrFail($id);
        $uangBayar = $request->jumlah_bayar;
        $sisaUang = $uangBayar;

        $daftarKasbon = Kasbon::where('anggota_id', $id)
                                ->where('status', '!=', 'lunas')
                                ->orderBy('created_at', 'asc')
                                ->get();

        if ($daftarKasbon->isEmpty()) {
            return back()->with('error', 'Anggota tidak memiliki hutang aktif.');
        }

        DB::beginTransaction();
        try {
            foreach ($daftarKasbon as $kasbon) {
                if ($sisaUang <= 0) break;

                if ($sisaUang >= $kasbon->sisa) {
                    $sisaUang -= $kasbon->sisa;
                    $kasbon->update([
                        'sisa' => 0,
                        'status' => 'lunas'
                    ]);
                } else {
                    $kasbon->update([
                        'sisa' => $kasbon->sisa - $sisaUang,
                        'status' => 'belum_lunas'
                    ]);
                    $sisaUang = 0;
                }
            }

            DB::commit();

            // --- BAGIAN PERBAIKAN: Hitung Sisa Akhir ---
            $totalHutangSekarang = Kasbon::where('anggota_id', $id)
                                        ->where('status', '!=', 'lunas')
                                        ->sum('sisa');

            if ($totalHutangSekarang <= 0) {
                $pesan = "Pembayaran Berhasil! Hutang anggota ini sekarang LUNAS.";
                if ($sisaUang > 0) {
                    $pesan .= " Ada kembalian Rp " . number_format($sisaUang, 0, ',', '.');
                }
            } else {
                $pesan = "Pembayaran Berhasil! Sisa hutang saat ini: Rp " . number_format($totalHutangSekarang, 0, ',', '.');
            }

            return back()->with('success', $pesan);

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function generatePDF(Request $request)
    {
        $anggota = Anggota::findOrFail($request->anggota_id);

        // Query Transaksi
        $query = Transaksi::with(['details.produk', 'kasbon'])
                    ->where('anggota_id', $request->anggota_id);

        // Filter Tanggal jika diisi
        if ($request->start_date && $request->end_date) {
            $query->whereBetween('tanggal', [$request->start_date, $request->end_date]);
        }

        $transaksi = $query->orderBy('tanggal', 'desc')->get();

        // Hitung Total-total
        $totalBelanja = $transaksi->sum('total');
        $totalKasbon = $transaksi->where('metode_pembayaran', 'kasbon')->sum('total');
        $totalDibayar = $transaksi->sum('bayar');

        $pdf = Pdf::loadView('master.anggota.anggota_pdf', compact('anggota', 'transaksi', 'totalBelanja', 'totalKasbon', 'totalDibayar', 'request'));

        // Set paper size ke A4
        $pdf->setPaper('a4', 'portrait');

        return $pdf->stream('Laporan_Transaksi_'.$anggota->nama.'.pdf');
    }
}
