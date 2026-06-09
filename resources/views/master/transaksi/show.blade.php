@extends('layouts.app', ['activePage' => 'transaksi.riwayat'])

@section('content')
<div class="p-6 min-h-screen bg-slate-100">
    <div class="max-w-4xl mx-auto">
        {{-- Breadcrumb --}}
        <div class="flex items-center gap-2 mb-6 text-sm">
            <a href="{{ route('master.transaksi.riwayat') }}" class="text-slate-500 hover:text-blue-600 transition-colors">Riwayat</a>
            <i class="fas fa-chevron-right text-[10px] text-slate-400"></i>
            <span class="text-slate-800 font-bold">#{{ $transaksi->kode_transaksi }}</span>
        </div>

        <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
            {{-- Header --}}
            <div class="bg-slate-800 p-8 text-white">
                <div class="flex justify-between items-center">
                    <div>
                        <h1 class="text-2xl font-black uppercase">Detail Transaksi</h1>
                        <p class="opacity-70 text-xs tracking-widest">KODE: {{ $transaksi->kode_transaksi }}</p>
                    </div>
                    <button
                        onclick="window.open('{{ route('master.transaksi.print', $transaksi->id) }}', '_blank')"
                        class="bg-white/10 hover:bg-white/20 px-4 py-2 rounded-xl border border-white/20 text-sm font-bold transition-all">
                        <i class="fas fa-print mr-2"></i>Cetak
                    </button>
                </div>
            </div>

            <div class="p-8">
                {{-- Info Utama --}}
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-10">
                    <div>
                        <label class="text-[10px] font-black text-slate-400 uppercase block mb-1">Pelanggan</label>
                        <p class="font-bold text-slate-800">{{ $transaksi->anggota->nama ?? 'Pelanggan Umum' }}</p>
                        <p class="text-xs text-slate-500">{{ $transaksi->anggota->nomor_anggota ?? '-' }}</p>
                    </div>
                    <div>
                        <label class="text-[10px] font-black text-slate-400 uppercase block mb-1">Waktu Transaksi</label>
                        <p class="font-bold text-slate-800">{{ \Carbon\Carbon::parse($transaksi->tanggal)->format('d M Y') }}</p>
                        <p class="text-xs text-slate-500">{{ $transaksi->created_at->format('H:i') }} WIB</p>
                    </div>
                    <div>
                        <label class="text-[10px] font-black text-slate-400 uppercase block mb-1">Metode & Kasir</label>
                        @php
                            $badgeColor = [
                                'cash' => 'text-green-600',
                                'transfer' => 'text-blue-600',
                                'qris' => 'text-purple-600',
                                'kasbon' => 'text-red-600'
                            ][$transaksi->metode_pembayaran] ?? 'text-slate-600';
                        @endphp
                        <span class="text-xs font-bold uppercase {{ $badgeColor }}">{{ $transaksi->metode_pembayaran }}</span>
                        <p class="text-xs text-slate-500">Oleh: {{ $transaksi->user->name }}</p>
                    </div>
                </div>

                {{-- Tabel Produk --}}
                <div class="border border-slate-100 rounded-2xl overflow-hidden mb-6">
                    <table class="w-full text-left border-collapse">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="p-4 text-[10px] font-black text-slate-500 uppercase">Produk</th>
                                <th class="p-4 text-[10px] font-black text-slate-500 uppercase text-center">Harga</th>
                                <th class="p-4 text-[10px] font-black text-slate-500 uppercase text-center">Qty</th>
                                <th class="p-4 text-[10px] font-black text-slate-500 uppercase text-right">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            @foreach($transaksi->details as $item)
                            <tr>
                                <td class="p-4 text-sm font-bold text-slate-800">
                                    {{ $item->produk->nama_produk }}
                                </td>
                                <td class="p-4 text-sm text-slate-600 text-center">
                                    {{ number_format($item->harga, 0, ',', '.') }}
                                </td>
                                <td class="p-4 text-sm text-slate-800 text-center font-bold">
                                    {{ $item->qty }}
                                </td>
                                <td class="p-4 text-sm text-slate-800 text-right font-bold">
                                    {{ number_format($item->subtotal, 0, ',', '.') }}
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Kalkulasi --}}
                <div class="flex justify-end">
                    <div class="w-full md:w-72 space-y-3 bg-slate-50 p-6 rounded-2xl">
                        <div class="flex justify-between text-sm">
                            <span class="text-slate-500 italic">Total Tagihan</span>
                            <span class="font-black text-slate-800">Rp {{ number_format($transaksi->total, 0, ',', '.') }}</span>
                        </div>

                        {{-- Logika Khusus Berdasarkan Metode Pembayaran --}}
                        @if($transaksi->metode_pembayaran == 'cash')
                            <div class="flex justify-between text-sm">
                                <span class="text-slate-500 italic">Dibayar (Tunai)</span>
                                <span class="font-bold text-green-600">Rp {{ number_format($transaksi->bayar, 0, ',', '.') }}</span>
                            </div>
                            <div class="h-px bg-slate-200 my-2"></div>
                            <div class="flex justify-between items-center">
                                <span class="text-xs font-black uppercase text-slate-400">Kembalian</span>
                                <span class="text-lg font-black text-blue-600">Rp {{ number_format($transaksi->kembalian, 0, ',', '.') }}</span>
                            </div>
                        @else
                            <div class="flex justify-between text-sm">
                                <span class="text-slate-500 italic">Status Bayar</span>
                                <span class="font-bold text-blue-600 uppercase text-xs">
                                    {{ $transaksi->metode_pembayaran == 'kasbon' ? 'Masuk Piutang' : 'Lunas (Non-Tunai)' }}
                                </span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-slate-500 italic">Nominal Bayar</span>
                                <span class="font-bold text-slate-800">Rp {{ number_format($transaksi->total, 0, ',', '.') }}</span>
                            </div>
                            <div class="h-px bg-slate-200 my-2"></div>
                            <div class="flex justify-center p-2 bg-blue-100 rounded-lg">
                                <span class="text-[10px] font-black uppercase text-blue-700">Pembayaran {{ $transaksi->metode_pembayaran }} Berhasil</span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
