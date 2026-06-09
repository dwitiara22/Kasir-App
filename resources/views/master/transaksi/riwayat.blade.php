@extends('layouts.app', ['activePage' => 'transaksi.riwayat'])

@section('content')
<div class="p-6 min-h-screen bg-slate-100">
    <div class="max-w-6xl mx-auto">
        {{-- Header --}}
        <div class="flex justify-between items-center mb-6">
            <div>
                <h2 class="text-2xl font-black text-slate-800 uppercase">Riwayat Transaksi</h2>
                <p class="text-sm text-slate-500">
                    @if(request('start_date') && request('end_date'))
                        Menampilkan transaksi dari: <b>{{ \Carbon\Carbon::parse(request('start_date'))->format('d M Y') }}</b> s/d <b>{{ \Carbon\Carbon::parse(request('end_date'))->format('d M Y') }}</b>
                    @elseif(request('start_date'))
                        Menampilkan transaksi tanggal: <b>{{ \Carbon\Carbon::parse(request('start_date'))->format('d M Y') }}</b>
                    @else
                        Menampilkan transaksi hari ini: <b>{{ now()->format('d M Y') }}</b>
                    @endif
                </p>
            </div>
            <a href="{{ route('master.transaksi.index') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2.5 rounded-xl font-bold text-sm shadow-lg shadow-blue-200 transition-all">
                <i class="fas fa-plus mr-2"></i>Transaksi Baru
            </a>
        </div>

        {{-- Filter & Search Card --}}
        <div class="mb-4 bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
            <form action="{{ route('master.transaksi.riwayat') }}" method="GET" class="space-y-4">
                <div class="flex flex-wrap items-end gap-4">

                    {{-- Pencarian --}}
                    <div class="flex-1 min-w-[250px]">
                        <label class="text-[10px] font-bold text-slate-400 uppercase mb-1 block">Cari Transaksi</label>
                        <div class="relative">
                            <input type="text" name="search" value="{{ request('search') }}"
                                   placeholder="Kode transaksi atau nama pelanggan..."
                                   class="w-full pl-10 pr-4 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all">
                            <i class="fas fa-search absolute left-3 top-3 text-slate-400 text-sm"></i>
                        </div>
                    </div>

                    {{-- Filter Tanggal --}}
                    <div class="w-full md:w-44">
                        <label class="text-[10px] font-bold text-slate-400 uppercase mb-1 block">Dari Tanggal / Spesifik</label>
                        <input type="date" name="start_date" value="{{ request('start_date') }}"
                               class="w-full py-2 px-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 transition-all">
                    </div>

                    <div class="w-full md:w-44">
                        <label class="text-[10px] font-bold text-slate-400 uppercase mb-1 block">Sampai Tanggal (Opsional)</label>
                        <input type="date" name="end_date" value="{{ request('end_date') }}"
                               class="w-full py-2 px-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 transition-all">
                    </div>

                    {{-- Baris Per Halaman --}}
                    <div class="w-full md:w-32">
                        <label class="text-[10px] font-bold text-slate-400 uppercase mb-1 block">Tampilkan</label>
                        <select name="perPage" class="w-full py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 transition-all">
                            <option value="10" {{ request('perPage') == 10 ? 'selected' : '' }}>10 Baris</option>
                            <option value="25" {{ request('perPage') == 25 ? 'selected' : '' }}>25 Baris</option>
                            <option value="50" {{ request('perPage') == 50 ? 'selected' : '' }}>50 Baris</option>
                            <option value="100" {{ request('perPage') == 100 ? 'selected' : '' }}>100 Baris</option>
                        </select>
                    </div>

                    {{-- Tombol Action --}}
                    <div class="flex gap-2">
                        <button type="submit" class="bg-slate-800 text-white px-6 py-2 rounded-xl text-sm font-bold hover:bg-slate-700 transition-all shadow-md">
                            <i class="fas fa-filter mr-1"></i> Filter
                        </button>

                        {{-- Tombol Reset --}}
                        <a href="{{ route('master.transaksi.riwayat') }}" class="bg-red-50 text-red-500 px-6 py-2 rounded-xl text-sm font-bold hover:bg-red-100 transition-all border border-red-100 flex items-center shadow-sm">
                            <i class="fas fa-undo mr-1"></i> Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>

        {{-- Tabel Riwayat --}}
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-slate-50 border-b border-slate-100">
                        <tr>
                            <th class="p-4 text-xs font-black text-slate-500 uppercase w-12">No</th>
                            <th class="p-4 text-xs font-black text-slate-500 uppercase">Kode / Tanggal</th>
                            <th class="p-4 text-xs font-black text-slate-500 uppercase">Pelanggan</th>
                            <th class="p-4 text-xs font-black text-slate-500 uppercase">Kasir</th>
                            <th class="p-4 text-xs font-black text-slate-500 uppercase">Metode</th>
                            <th class="p-4 text-xs font-black text-slate-500 uppercase text-right">Total Tagihan</th>
                            <th class="p-4 text-xs font-black text-slate-500 uppercase text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @forelse($riwayat as $index => $t)
                        <tr class="hover:bg-slate-50 transition-colors">
                            <td class="p-4 text-sm font-bold text-slate-400">
                                {{ $riwayat->firstItem() + $index }}
                            </td>
                            <td class="p-4">
                                <div class="font-bold text-slate-800 text-sm">#{{ $t->kode_transaksi }}</div>
                                <div class="text-[10px] text-slate-400 font-medium uppercase tracking-tighter">
                                    {{ \Carbon\Carbon::parse($t->tanggal)->format('d M Y') }} | {{ $t->created_at->format('H:i') }}
                                </div>
                            </td>
                            <td class="p-4">
                                <div class="flex flex-col">
                                    <span class="text-sm font-bold text-slate-700">{{ $t->anggota->nama ?? 'Pelanggan Umum' }}</span>
                                    @if($t->anggota)
                                        <span class="text-[10px] text-blue-500 font-bold uppercase">Member</span>
                                    @endif
                                </div>
                            </td>
                            <td class="p-4">
                                <span class="text-xs font-medium text-slate-600">{{ $t->user->name ?? 'System' }}</span>
                            </td>
                            <td class="p-4">
                                @php
                                    $color = [
                                        'cash' => 'bg-green-100 text-green-600',
                                        'kasbon' => 'bg-red-100 text-red-600',
                                        'transfer' => 'bg-blue-100 text-blue-600',
                                        'qris' => 'bg-purple-100 text-purple-600'
                                    ][$t->metode_pembayaran] ?? 'bg-slate-100 text-slate-600';
                                @endphp
                                <span class="px-2.5 py-1 rounded-lg text-[10px] font-black uppercase {{ $color }}">
                                    {{ $t->metode_pembayaran }}
                                </span>
                            </td>
                            <td class="p-4 text-right">
                                <div class="font-bold text-blue-600 text-sm">Rp {{ number_format($t->total, 0, ',', '.') }}</div>
                            </td>
                            <td class="p-4 text-center">
                                <div class="flex justify-center gap-2">
                                    <button onclick="window.open('{{ route('master.transaksi.print', $t->id) }}', '_blank')"
                                            class="w-8 h-8 flex items-center justify-center rounded-lg bg-slate-100 text-slate-500 hover:bg-blue-600 hover:text-white transition-all shadow-sm"
                                            title="Cetak Struk">
                                        <i class="fas fa-print text-xs"></i>
                                    </button>
                                    <a href="{{ route('master.transaksi.show', $t->id) }}"
                                       class="w-8 h-8 flex items-center justify-center rounded-lg bg-slate-100 text-slate-500 hover:bg-orange-500 hover:text-white transition-all shadow-sm">
                                        <i class="fas fa-eye text-xs"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="p-10 text-center">
                                <div class="flex flex-col items-center">
                                    <i class="fas fa-history text-4xl text-slate-200 mb-3"></i>
                                    <p class="text-slate-400 italic font-medium">Data tidak ditemukan.</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination Footer --}}
            @if($riwayat->hasPages())
            <div class="p-4 bg-slate-50 border-t border-slate-100">
                {{ $riwayat->links() }}
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
