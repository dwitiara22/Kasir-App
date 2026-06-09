@extends('layouts.app', ['activePage' => 'transaksi.kasbon'])

@section('content')
<div class="p-6 min-h-screen bg-slate-100">
    <div class="max-w-6xl mx-auto">

        {{-- Header & Statistik --}}
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
            <div>
                <h1 class="text-2xl font-black text-slate-800 uppercase tracking-tight">Data Kasbon Anggota</h1>
                <p class="text-sm text-slate-500">Monitoring piutang Kopmart SUPM Pariaman</p>
            </div>

            <div class="bg-white p-3 px-5 rounded-2xl shadow-sm border border-slate-200 flex items-center gap-4">
                <div class="text-right">
                    <p class="text-[10px] font-black text-slate-400 uppercase">Total Piutang Aktif</p>
                    <p class="font-bold text-red-600 text-lg">
                        Rp {{ number_format($kasbons->where('status', 'belum_lunas')->sum('sisa'), 0, ',', '.') }}
                    </p>
                </div>
                <div class="w-10 h-10 bg-red-50 text-red-500 rounded-xl flex items-center justify-center shadow-sm">
                    <i class="fas fa-wallet"></i>
                </div>
            </div>
        </div>

        {{-- Toolbar: Pencarian --}}
        <div class="mb-4 flex flex-col md:flex-row gap-4 items-center justify-between">
            <form action="{{ route('master.kasbon.index') }}" method="GET" class="w-full md:w-96 relative group">
                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Cari nama anggota atau kode transaksi..."
                    class="w-full pl-10 pr-4 py-2.5 bg-white border border-slate-200 rounded-2xl text-sm focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 outline-none transition-all shadow-sm group-hover:border-slate-300">
                <div class="absolute left-4 top-3 text-slate-400">
                    <i class="fas fa-search text-xs"></i>
                </div>
            </form>

            @if(request('search'))
                <a href="{{ route('master.kasbon.index') }}" class="text-xs font-bold text-blue-600 hover:text-blue-800 flex items-center gap-1 bg-blue-50 px-3 py-2 rounded-xl transition-all">
                    <i class="fas fa-sync-alt"></i> Reset Pencarian
                </a>
            @endif
        </div>

        {{-- Table Card --}}
        <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-800 text-white">
                            <th class="p-4 text-[10px] font-bold uppercase w-16 text-center">No</th>
                            <th class="p-4 text-[10px] font-bold uppercase">Anggota</th>
                            <th class="p-4 text-[10px] font-bold uppercase text-center">Kode Transaksi</th>
                            <th class="p-4 text-[10px] font-bold uppercase text-right">Total Pinjaman</th>
                            <th class="p-4 text-[10px] font-bold uppercase text-right">Sisa Tagihan</th>
                            <th class="p-4 text-[10px] font-bold uppercase text-center">Status</th>
                            <th class="p-4 text-[10px] font-bold uppercase text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($kasbons as $index => $k)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="p-4 text-center text-xs font-bold text-slate-400">
                                {{ $kasbons->firstItem() + $index }}
                            </td>
                            <td class="p-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 bg-gradient-to-br from-blue-500 to-blue-600 text-white rounded-xl flex items-center justify-center font-black text-xs shadow-sm">
                                        {{ substr($k->anggota->nama, 0, 1) }}
                                    </div>
                                    <div>
                                        <p class="font-bold text-slate-800 text-sm leading-none">{{ $k->anggota->nama }}</p>
                                        <p class="text-[9px] text-slate-400 mt-1.5 uppercase font-semibold tracking-wider">{{ $k->anggota->nomor_anggota }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="p-4 text-center">
                                <span class="bg-slate-100 px-2 py-1 rounded-lg text-[10px] font-mono font-bold text-slate-600 border border-slate-200">
                                    #{{ $k->transaksi->kode_transaksi }}
                                </span>
                                <p class="text-[9px] text-slate-400 mt-1.5">{{ $k->created_at->format('d M Y') }}</p>
                            </td>
                            <td class="p-4 text-right font-medium text-slate-600 text-sm">
                                Rp {{ number_format($k->jumlah, 0, ',', '.') }}
                            </td>
                            <td class="p-4 text-right">
                                <span class="font-black text-sm {{ $k->sisa > 0 ? 'text-red-600' : 'text-slate-400' }}">
                                    Rp {{ number_format($k->sisa, 0, ',', '.') }}
                                </span>
                            </td>
                            <td class="p-4 text-center">
                                @if($k->status == 'lunas')
                                    <span class="bg-green-100 text-green-700 text-[9px] font-black px-2.5 py-1.5 rounded-lg uppercase tracking-wider inline-block italic">
                                        <i class="fas fa-check-circle mr-1"></i> Lunas
                                    </span>
                                @else
                                    <span class="bg-orange-100 text-orange-700 text-[9px] font-black px-2.5 py-1.5 rounded-lg uppercase tracking-wider inline-block">
                                        Belum Lunas
                                    </span>
                                @endif
                            </td>
                            <td class="p-4">
                                <div class="flex justify-center gap-2">
                                    {{-- 1. Tombol Detail / Form Bayar --}}
                                    <a href="{{ route('master.kasbon.show', $k->id) }}"
                                       class="w-8 h-8 flex items-center justify-center bg-blue-50 text-blue-600 rounded-lg hover:bg-blue-600 hover:text-white transition-all border border-blue-100"
                                       title="Bayar Cicilan / Detail">
                                        <i class="fas fa-hand-holding-usd text-[10px]"></i>
                                    </a>

                                    {{-- 2. Tombol Cetak Struk Pembayaran Terakhir (Hanya jika sisa < jumlah awal / sudah ada cicilan) --}}
                                    @php
                                        $pembayaranTerakhir = $k->pembayarans->last();
                                    @endphp

                                    @if($pembayaranTerakhir)
                                    <a href="{{ route('master.kasbon.print_pembayaran', $pembayaranTerakhir->id) }}" target="_blank"
                                       class="w-8 h-8 flex items-center justify-center bg-green-50 text-green-600 rounded-lg hover:bg-green-600 hover:text-white transition-all border border-green-100"
                                       title="Cetak Struk Pembayaran Terakhir">
                                        <i class="fas fa-receipt text-[10px]"></i>
                                    </a>
                                    @endif

                                    {{-- 3. Tombol Print Nota Belanja Asli --}}
                                    <a href="{{ route('master.transaksi.print', $k->transaksi_id) }}" target="_blank"
                                       class="w-8 h-8 flex items-center justify-center bg-slate-50 text-slate-500 rounded-lg hover:bg-slate-800 hover:text-white transition-all border border-slate-200"
                                       title="Print Nota Belanja">
                                        <i class="fas fa-shopping-cart text-[10px]"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="p-16 text-center text-slate-400">
                                <i class="fas fa-folder-open text-3xl mb-3 block"></i>
                                <p class="font-medium">Data kasbon tidak ditemukan.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="px-6 py-4 bg-slate-50 border-t border-slate-100">
                {{ $kasbons->links() }}
            </div>
        </div>

        {{-- Legend --}}
        <div class="mt-6 flex flex-wrap gap-4 items-center text-[10px] text-slate-400 font-bold uppercase tracking-wider">
            <div class="flex items-center gap-2 px-4 py-2 bg-white rounded-2xl border border-slate-200 shadow-sm">
                <div class="w-2 h-2 rounded-full bg-red-600 animate-pulse"></div> Tagihan Aktif
            </div>
            <div class="flex items-center gap-2 px-4 py-2 bg-white rounded-2xl border border-slate-200 shadow-sm">
                <div class="w-2 h-2 rounded-full bg-green-500"></div> Selesai/Lunas
            </div>
            <div class="flex items-center gap-2 px-4 py-2 bg-white rounded-2xl border border-slate-200 shadow-sm lowercase italic font-normal">
                <i class="fas fa-receipt text-green-600"></i> = Cetak Struk Bayar
            </div>
        </div>
    </div>
</div>

{{-- Scripts --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    {{-- Notifikasi Sukses --}}
    @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: "{{ session('success') }}",
            timer: 2500,
            showConfirmButton: false,
            borderRadius: '20px'
        });
    @endif

    {{-- Auto-Print setelah bayar --}}
    @if(session('print_id'))
        window.open("{{ route('master.kasbon.print_pembayaran', session('print_id')) }}", "_blank");
    @endif
</script>
@endsection
