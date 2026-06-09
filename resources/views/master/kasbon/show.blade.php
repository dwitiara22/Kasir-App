@extends('layouts.app', ['activePage' => 'transaksi.kasbon'])

@section('content')
<div class="p-6 bg-slate-50 min-h-screen">
    <div class="max-w-4xl mx-auto">
        <div class="flex justify-between items-center mb-4">
            <a href="{{ route('master.kasbon.index') }}" class="text-slate-400 text-sm font-bold hover:text-slate-600 inline-block uppercase">
                <i class="fas fa-arrow-left mr-2"></i> Kembali
            </a>
            
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="md:col-span-2 space-y-6">
                {{-- Info Utama --}}
                <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-200">
                    <div class="flex justify-between items-start mb-4">
                        <h3 class="font-black text-slate-800 uppercase tracking-tighter">Detail Transaksi Kasbon</h3>
                        <span class="px-4 py-1.5 rounded-full text-[10px] font-black uppercase {{ $kasbon->status == 'lunas' ? 'bg-green-100 text-green-600' : 'bg-orange-100 text-orange-600' }}">
                            {{ $kasbon->status }}
                        </span>
                    </div>

                    <div class="p-4 bg-slate-900 rounded-2xl border border-slate-800 shadow-inner">
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Sisa Tagihan Sekarang</p>
                        <p class="text-3xl font-black text-white">Rp {{ number_format($kasbon->sisa, 0, ',', '.') }}</p>
                    </div>

                    <div class="mt-6 grid grid-cols-2 gap-6 text-sm">
                        <div class="p-3 bg-slate-50 rounded-xl border border-slate-100">
                            <p class="text-slate-400 text-[9px] font-black uppercase mb-1">Anggota</p>
                            <p class="font-bold text-slate-700">{{ $kasbon->anggota->nama }}</p>
                        </div>
                        <div class="p-3 bg-slate-50 rounded-xl border border-slate-100">
                            <p class="text-slate-400 text-[9px] font-black uppercase mb-1">Nota Asli Belanja</p>
                            <a href="{{ route('master.transaksi.print', $kasbon->transaksi_id) }}" target="_blank" class="font-mono font-bold text-blue-600 hover:underline italic flex items-center gap-2">
                                #{{ $kasbon->transaksi->kode_transaksi }} <i class="fas fa-print text-[10px]"></i>
                            </a>
                        </div>
                    </div>
                </div>

                {{-- Tabel Riwayat --}}
                <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
                    <div class="p-5 border-b border-slate-100 bg-slate-50/50 flex justify-between items-center">
                        <h4 class="text-xs font-black text-slate-700 uppercase">Riwayat Pembayaran</h4>
                    </div>
                    <table class="w-full text-left text-sm border-collapse">
                        <thead class="bg-slate-50 text-slate-400 text-[10px] uppercase font-bold">
                            <tr>
                                <th class="p-4">Tanggal</th>
                                <th class="p-4 text-right">Jumlah Bayar</th>
                                <th class="p-4 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($kasbon->pembayarans as $bayar)
                            <tr class="hover:bg-slate-50">
                                <td class="p-4 text-slate-600 font-medium">
                                    {{ \Carbon\Carbon::parse($bayar->tanggal_bayar)->format('d/m/Y') }}
                                    <p class="text-[9px] text-slate-400 font-bold uppercase mt-0.5">{{ $bayar->metode_pembayaran ?? 'Cash' }}</p>
                                </td>
                                <td class="p-4 text-right font-bold text-green-600 font-mono">Rp {{ number_format($bayar->jumlah_bayar, 0, ',', '.') }}</td>
                                <td class="p-4 text-center">
                                    {{-- Tombol Cetak Struk Per Baris --}}
                                    <a href="{{ route('master.kasbon.print_pembayaran', $bayar->id) }}" target="_blank"
                                       class="inline-flex items-center justify-center w-8 h-8 bg-slate-100 text-slate-600 rounded-lg hover:bg-slate-800 hover:text-white transition-all shadow-sm"
                                       title="Cetak Struk Ini">
                                        <i class="fas fa-receipt text-[10px]"></i>
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="p-8 text-center text-slate-400 italic text-xs">Belum ada cicilan.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Form Bayar --}}
            <div class="space-y-4">
                @if($kasbon->status != 'lunas')
                <div class="bg-white p-6 rounded-3xl shadow-lg border border-orange-100 sticky top-6">
                    <h3 class="font-black text-slate-800 uppercase tracking-tighter mb-4">Input Pembayaran</h3>
                    <form action="{{ route('master.kasbon.bayar', $kasbon->id) }}" method="POST" class="space-y-4">
                        @csrf
                        {{-- Field Tanggal Bayar (Otomatis Hari Ini) --}}
                        <input type="hidden" name="tanggal_bayar" value="{{ date('Y-m-d') }}">

                        <div>
                            <label class="text-[10px] font-bold text-slate-400 uppercase block mb-1">Jumlah Bayar (Rp)</label>
                            <input type="number" name="jumlah_bayar" max="{{ $kasbon->sisa }}" required autofocus
                                class="w-full p-4 bg-slate-50 border-2 border-slate-100 rounded-2xl focus:border-orange-500 focus:bg-white outline-none font-black text-2xl transition-all"
                                placeholder="0">
                            <p class="mt-2 text-[10px] text-slate-400 font-bold uppercase italic">* Maksimal: Rp {{ number_format($kasbon->sisa, 0, ',', '.') }}</p>
                        </div>

                        <button type="submit" class="w-full py-4 bg-orange-600 hover:bg-orange-700 text-white font-black rounded-2xl shadow-lg shadow-orange-200 transition-all active:scale-95 uppercase text-xs flex items-center justify-center gap-2">
                            <i class="fas fa-save"></i> Simpan & Cetak Struk
                        </button>
                    </form>
                </div>
                @else
                {{-- Card Jika Lunas --}}
                <div class="bg-green-500 p-6 rounded-3xl shadow-lg text-white text-center">
                    <div class="w-16 h-16 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-check-double text-2xl text-white"></i>
                    </div>
                    <h3 class="font-black uppercase tracking-widest text-lg">Tagihan Lunas</h3>
                    <p class="text-xs text-green-100 mt-2 font-medium">Terima kasih atas pembayarannya!</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- SweetAlert & Auto-Print --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    {{-- 1. Notifikasi Sukses --}}
    @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: "{{ session('success') }}",
            timer: 3000,
            showConfirmButton: false
        });
    @endif

    {{-- 2. Logika Cetak Struk Otomatis --}}
    @if(session('print_id'))
        // Buka struk thermal di tab baru
        const printUrl = "{{ route('master.kasbon.print_pembayaran', session('print_id')) }}";
        window.open(printUrl, "_blank");
    @endif
</script>

<style>
@media print {
    /* Sembunyikan semua kecuali area detail */
    nav, aside, button, a[href*="index"], form, .sticky, .text-center > a, .bg-green-500 { display: none !important; }
    body { background: white !important; padding: 0 !important; }
    .max-w-4xl { max-width: 100% !important; margin: 0 !important; width: 100% !important; }
    .shadow-sm, .shadow-lg { border: 1px solid #ddd !important; box-shadow: none !important; }
    .bg-slate-900 { background: #f1f5f9 !important; border: 1.5px solid black !important; }
    .bg-slate-900 p, .bg-slate-900 .text-3xl { color: black !important; }
}
</style>
@endsection
