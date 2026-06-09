<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\Kasbon;
use App\Models\PembayaranKasbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KasbonController extends Controller
{
    public function index(Request $request)
    {
        $query = Kasbon::with(['anggota', 'transaksi']);

        // Fitur Pencarian
        if ($request->has('search')) {
            $search = $request->search;
            $query->whereHas('anggota', function($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                ->orWhere('nomor_anggota', 'like', "%{$search}%");
            })->orWhereHas('transaksi', function($q) use ($search) {
                $q->where('kode_transaksi', 'like', "%{$search}%");
            });
        }

        // Menggunakan Paginate (10 data per halaman)
        // appends(request()->all()) penting agar pencarian tidak hilang saat pindah halaman
        $kasbons = $query->latest()->paginate(10)->appends($request->all());

        return view('master.kasbon.index', compact('kasbons'));
    }
    public function show($id)
    {
        // Mengambil kasbon beserta riwayat pembayarannya
        $kasbon = Kasbon::with(['anggota', 'transaksi', 'pembayarans'])->findOrFail($id);
        return view('master.kasbon.show', compact('kasbon'));
    }

    public function bayar(Request $request, $id)
    {
        $request->validate([
            'jumlah_bayar' => 'required|numeric|min:1',
            'tanggal_bayar' => 'required|date',
        ]);

        $kasbon = Kasbon::findOrFail($id);

        if ($request->jumlah_bayar > $kasbon->sisa) {
            return back()->with('error', 'Jumlah bayar melebihi sisa tagihan.');
        }

        $pembayaranId = DB::transaction(function () use ($request, $kasbon) {
            // 1. Simpan Riwayat Pembayaran
            $bayar = PembayaranKasbon::create([
                'kasbon_id' => $kasbon->id,
                'jumlah_bayar' => $request->jumlah_bayar,
                'tanggal_bayar' => $request->tanggal_bayar,
            ]);

            // 2. Update Sisa
            $kasbon->sisa -= $request->jumlah_bayar;
            if ($kasbon->sisa <= 0) {
                $kasbon->status = 'lunas';
                $kasbon->sisa = 0;
            }
            $kasbon->save();

            return $bayar->id;
        });

        // Jika lunas, kita bisa kirimkan ID pembayaran terakhir untuk di-print
        if ($kasbon->status == 'lunas') {
            return redirect()->route('master.kasbon.show', $id)
                ->with('success', 'Pembayaran Berhasil! Tagihan Telah LUNAS.')
                ->with('print_id', $pembayaranId); // Kirim ID untuk trigger print
        }

        return redirect()->route('master.kasbon.show', $id)->with('success', 'Pembayaran cicilan berhasil dicatat.');
    }

    public function printPembayaran($id)
    {
        $pembayaran = PembayaranKasbon::with(['kasbon.anggota', 'kasbon.transaksi'])->findOrFail($id);
        return view('master.kasbon.print_pembayaran', compact('pembayaran'));
    }
}
