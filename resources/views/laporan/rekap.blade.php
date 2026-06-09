@extends('layouts.app', ['activePage' => 'laporan'])

@section('content')
<div class="min-h-screen bg-gray-50 pb-12">
    {{-- Header & Breadcrumbs --}}
    <nav class="bg-white border-b border-gray-200 px-4 md:px-6 py-4 mb-6">
        <div class="container mx-auto flex items-center text-xs md:text-sm text-gray-500">
            <a href="{{ route('dashboard') }}" class="hover:text-blue-600 transition">Dashboard</a>
            <span class="mx-2">/</span>
            <span class="text-gray-800 font-medium">Rekap Laporan Keuangan</span>
        </div>
    </nav>

    <div class="container mx-auto px-4 md:px-6">
        {{-- Title & Action Section --}}
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
            <div>
                <h1 class="text-2xl md:text-3xl font-bold text-gray-900 tracking-tight">Rekap Laporan</h1>
                <p class="text-gray-600 flex items-center gap-2 mt-1 text-sm md:text-base">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                    Periode:
                    <span class="font-semibold text-blue-600 text-xs md:text-sm">
                        {{ \Carbon\Carbon::parse($start_date)->translatedFormat('d M Y') }}
                        <span class="text-gray-400 mx-1">-</span>
                        {{ \Carbon\Carbon::parse($end_date)->translatedFormat('d M Y') }}
                    </span>
                </p>
            </div>

            <div class="flex flex-row w-full md:w-auto gap-3">
               {{-- Ganti tag <a> Export Excel Anda dengan ini --}}
                <a href="{{ route('laporan.rekap.export', request()->all()) }}"
                class="flex-1 md:flex-none inline-flex justify-center items-center px-4 py-2 bg-green-600 rounded-xl font-semibold text-white hover:bg-green-700 shadow-md shadow-green-100 transition text-sm">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    Export Excel
                </a>
            </div>
        </div>

        {{-- Filter Section --}}
        <div class="bg-white p-4 md:p-6 rounded-2xl shadow-sm border border-gray-100 mb-8">
            <form action="{{ route('laporan.rekap') }}" method="GET" class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
                <div class="md:col-span-3 space-y-2">
                    <label class="text-[10px] md:text-xs font-bold text-gray-500 uppercase tracking-wider">Cari Transaksi</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                        </span>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Kode/Kasir..."
                            class="block w-full border-gray-200 rounded-xl focus:ring-blue-500 focus:border-blue-500 pl-10 py-2.5 bg-gray-50 text-sm">
                    </div>
                </div>

                <div class="md:col-span-3 space-y-2">
                    <label class="text-[10px] md:text-xs font-bold text-gray-500 uppercase tracking-wider">Mulai Tanggal</label>
                    <input type="date" name="start_date" value="{{ $start_date }}"
                        class="block w-full border-gray-200 rounded-xl focus:ring-blue-500 focus:border-blue-500 py-2.5 bg-gray-50 text-sm px-4">
                </div>

                <div class="md:col-span-3 space-y-2">
                    <label class="text-[10px] md:text-xs font-bold text-gray-500 uppercase tracking-wider">Sampai Tanggal</label>
                    <input type="date" name="end_date" value="{{ $end_date }}"
                        class="block w-full border-gray-200 rounded-xl focus:ring-blue-500 focus:border-blue-500 py-2.5 bg-gray-50 text-sm px-4">
                </div>

                <div class="md:col-span-3 flex gap-2">
                    <button type="submit" class="flex-1 bg-blue-600 text-white font-bold py-2.5 rounded-xl hover:bg-blue-700 transition shadow-lg shadow-blue-100 flex justify-center items-center gap-2 text-sm">
                        Filter
                    </button>
                    <a href="{{ route('laporan.rekap') }}" class="px-4 py-2.5 bg-gray-100 text-gray-600 rounded-xl hover:bg-gray-200 transition flex items-center justify-center" title="Reset">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" /></svg>
                    </a>
                </div>
            </form>
        </div>

        {{-- Statistics Widgets --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6 mb-8">
            <div class="bg-white p-5 rounded-2xl shadow-sm border-b-4 border-blue-500">
                <div class="text-gray-500 text-[10px] font-bold uppercase">Total Omzet</div>
                <div class="text-xl md:text-2xl font-black text-gray-900 mt-1">Rp {{ number_format($total_omzet, 0, ',', '.') }}</div>
            </div>

            <div class="bg-white p-5 rounded-2xl shadow-sm border-b-4 border-green-500">
                <div class="text-green-600 text-[10px] font-bold uppercase">Uang Masuk</div>
                <div class="text-xl md:text-2xl font-black text-gray-900 mt-1">Rp {{ number_format($total_uang_masuk, 0, ',', '.') }}</div>
            </div>

            <div class="bg-white p-5 rounded-2xl shadow-sm border-b-4 border-orange-500">
                <div class="text-orange-600 text-[10px] font-bold uppercase">Piutang (Kasbon)</div>
                <div class="text-xl md:text-2xl font-black text-gray-900 mt-1">Rp {{ number_format($total_kasbon_pending, 0, ',', '.') }}</div>
            </div>

            <div class="bg-white p-5 rounded-2xl shadow-sm border-b-4 border-purple-600">
                <div class="text-purple-600 text-[10px] font-bold uppercase">Estimasi Laba</div>
                <div class="text-xl md:text-2xl font-black text-gray-900 mt-1">Rp {{ number_format($total_keuntungan, 0, ',', '.') }}</div>
            </div>
        </div>

        {{-- Detail Payment Breakdown --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
            <div class="lg:col-span-2 bg-white p-5 md:p-6 rounded-2xl shadow-sm border border-gray-100">
                <h4 class="text-xs font-bold text-gray-500 uppercase tracking-widest mb-6">Rincian Sumber Uang</h4>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-3 md:gap-4">
                    <div class="p-3 md:p-4 bg-gray-50 rounded-xl border border-gray-100 text-center md:text-left">
                        <p class="text-[9px] font-bold text-gray-400 uppercase">Cash</p>
                        <p class="text-sm md:text-base font-bold text-gray-800">Rp {{ number_format($total_cash, 0, ',', '.') }}</p>
                    </div>
                    <div class="p-3 md:p-4 bg-gray-50 rounded-xl border border-gray-100 text-center md:text-left">
                        <p class="text-[9px] font-bold text-gray-400 uppercase">Transfer</p>
                        <p class="text-sm md:text-base font-bold text-gray-800">Rp {{ number_format($total_transfer, 0, ',', '.') }}</p>
                    </div>
                    <div class="p-3 md:p-4 bg-gray-50 rounded-xl border border-gray-100 text-center md:text-left">
                        <p class="text-[9px] font-bold text-gray-400 uppercase">QRIS</p>
                        <p class="text-sm md:text-base font-bold text-gray-800">Rp {{ number_format($total_qris, 0, ',', '.') }}</p>
                    </div>
                    <div class="p-3 md:p-4 bg-blue-50 rounded-xl border border-blue-100 text-center md:text-left">
                        <p class="text-[9px] font-bold text-blue-400 uppercase">Cicilan</p>
                        <p class="text-sm md:text-base font-bold text-blue-700">Rp {{ number_format($cicilan_masuk, 0, ',', '.') }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-gradient-to-br from-gray-900 to-gray-800 p-6 rounded-2xl shadow-lg text-white flex flex-col justify-center text-center lg:text-left">
                <h4 class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Rerata Laba Harian</h4>
                @php
                    $days = \Carbon\Carbon::parse($start_date)->diffInDays(\Carbon\Carbon::parse($end_date)) ?: 1;
                    $laba_harian = $total_keuntungan / $days;
                @endphp
                <div class="text-3xl font-black text-blue-400">Rp {{ number_format($laba_harian, 0, ',', '.') }}</div>
                <p class="text-[10px] text-gray-400 mt-2 uppercase">Berdasarkan periode filter</p>
            </div>
        </div>

        {{-- Detail Analysis --}}
        <div class="bg-white p-5 md:p-6 rounded-2xl shadow-sm border border-gray-100 mb-8">
            <h4 class="text-xs font-bold text-gray-500 uppercase tracking-widest mb-6 text-center">Volume Pembayaran</h4>
            <div class="flex justify-around items-center">
                <div class="text-center">
                    <p class="text-[10px] font-bold text-gray-400 uppercase mb-1">Lunas</p>
                    <p class="text-2xl font-black text-green-600">{{ $transaksis->where('metode_pembayaran', '!=', 'kasbon')->count() }}</p>
                    <p class="text-[10px] text-gray-400">Transaksi</p>
                </div>
                <div class="w-px h-12 bg-gray-100"></div>
                <div class="text-center">
                    <p class="text-[10px] font-bold text-gray-400 uppercase mb-1">Kasbon</p>
                    <p class="text-2xl font-black text-red-600">{{ $transaksis->where('metode_pembayaran', 'kasbon')->count() }}</p>
                    <p class="text-[10px] text-gray-400">Transaksi</p>
                </div>
            </div>
        </div>

        {{-- Table Section --}}
        <div class="bg-white rounded-2xl shadow-sm overflow-hidden border border-gray-100">
            <div class="overflow-x-auto">
                {{-- Mode Desktop Table --}}
                <table class="w-full text-left hidden md:table">
                    <thead class="bg-gray-50 border-b border-gray-100">
                        <tr>
                            <th class="px-6 py-4 text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] text-center">No</th>
                            <th class="px-6 py-4 text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">Kode</th>
                            <th class="px-6 py-4 text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] text-center">Tanggal</th>
                            <th class="px-6 py-4 text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">Pelanggan</th>
                            <th class="px-6 py-4 text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">Kasir</th>
                            <th class="px-6 py-4 text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] text-center">Metode</th>
                            <th class="px-6 py-4 text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] text-right">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($transaksis as $t)
                        <tr class="hover:bg-blue-50/50 transition">
                            <td class="px-6 py-4 text-center text-xs text-gray-400">
                                {{ ($transaksis->currentPage() - 1) * $transaksis->perPage() + $loop->iteration }}
                            </td>
                            <td class="px-6 py-4">
                                <span class="bg-gray-100 text-gray-700 px-3 py-1.5 rounded-lg text-xs font-mono font-bold">
                                    #{{ $t->kode_transaksi }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600 text-center">
                                {{ \Carbon\Carbon::parse($t->tanggal)->format('d/m/Y') }}
                            </td>
                            <td class="px-6 py-4">
                                @if($t->anggota_id && $t->anggota)
                                    <div class="flex flex-col">
                                        <span class="text-sm font-bold text-gray-800">{{ $t->anggota->nama }}</span>
                                        <span class="text-[10px] font-bold text-blue-500 uppercase">Anggota</span>
                                    </div>
                                @else
                                    <div class="flex flex-col text-gray-400 italic">
                                        <span class="text-sm">Umum</span>
                                    </div>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm font-semibold text-gray-800">{{ $t->user->name }}</div>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black {{ $t->metode_pembayaran == 'kasbon' ? 'bg-red-50 text-red-600' : 'bg-green-50 text-green-600' }} uppercase">
                                    {{ $t->metode_pembayaran }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <span class="text-sm font-bold text-gray-900 font-mono">Rp {{ number_format($t->total, 0, ',', '.') }}</span>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="7" class="px-6 py-10 text-center text-gray-400">Data Kosong</td></tr>
                        @endforelse
                    </tbody>
                </table>

                {{-- Mode Mobile List (Hanya muncul di layar kecil) --}}
                <div class="md:hidden divide-y divide-gray-100">
                    @forelse($transaksis as $t)
                    <div class="p-4 space-y-3">
                        <div class="flex justify-between items-start">
                            <span class="text-[10px] font-mono font-bold bg-gray-100 text-gray-600 px-2 py-1 rounded">#{{ $t->kode_transaksi }}</span>
                            <span class="text-xs text-gray-400">{{ \Carbon\Carbon::parse($t->tanggal)->format('d/m/Y') }}</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <div>
                                <p class="text-sm font-bold text-gray-800">{{ $t->anggota->nama ?? 'Umum' }}</p>
                                <p class="text-[10px] text-gray-400">Kasir: {{ $t->user->name }}</p>
                            </div>
                            <div class="text-right">
                                <p class="text-sm font-black text-gray-900 font-mono">Rp {{ number_format($t->total, 0, ',', '.') }}</p>
                                <span class="text-[9px] font-bold uppercase {{ $t->metode_pembayaran == 'kasbon' ? 'text-red-500' : 'text-green-500' }}">
                                    {{ $t->metode_pembayaran }}
                                </span>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="p-10 text-center text-gray-400">Data tidak ditemukan</div>
                    @endforelse
                </div>
            </div>

            {{-- Pagination --}}
            <div class="bg-gray-50 px-4 md:px-6 py-4 border-t border-gray-100">
                @if(method_exists($transaksis, 'links'))
                    <div class="flex flex-col md:flex-row justify-between items-center gap-4">
                        <div class="text-[10px] md:text-xs text-gray-500 font-medium">
                            Menampilkan <span class="text-gray-900 font-bold">{{ $transaksis->firstItem() ?? 0 }}</span> - <span class="text-gray-900 font-bold">{{ $transaksis->lastItem() ?? 0 }}</span> dari <span class="text-gray-900 font-bold">{{ $transaksis->total() }}</span>
                        </div>
                        <div class="pagination-custom scale-90 md:scale-100">
                            {{ $transaksis->appends(request()->all())->links() }}
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<style>
    /* Pagination Fix */
    .pagination-custom nav svg { width: 20px; display: inline; }
    .pagination-custom nav div:first-child { display: none; }

    /* Hide horizontal scrollbar but keep functionality */
    .overflow-x-auto::-webkit-scrollbar { display: none; }
    .overflow-x-auto { -ms-overflow-style: none; scrollbar-width: none; }

    @media print {
        nav, form, button, a, .pagination-custom, .no-print { display: none !important; }
        body { background-color: white !important; }
        .container { width: 100% !important; max-width: none !important; padding: 0 !important; margin: 0 !important; }
        .shadow-sm, .shadow-lg, .shadow-md { box-shadow: none !important; border: 1px solid #f3f4f6 !important; }
        table { border-collapse: collapse !important; display: table !important; }
        .md\:hidden { display: none !important; }
        th, td { border: 1px solid #f3f4f6 !important; font-size: 10px !important; }
    }
</style>
@endsection
