@extends('layouts.app', ['activePage' => 'dashboard'])

@section('content')
<div class="p-6 bg-slate-50 min-h-screen">

    {{-- HEADER & FILTER --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between mb-8 gap-4">
        <div>
            <h2 class="text-2xl font-extrabold text-slate-800 tracking-tight">Kopmart Dashboard</h2>
            <p class="text-sm text-slate-500 italic uppercase tracking-tighter">Analitik Keuangan & Piutang Anggota</p>
        </div>

        <form action="{{ route('dashboard') }}" method="GET" class="flex items-center gap-2 bg-white p-2 rounded-xl shadow-sm border border-slate-200">
            <input type="date" name="tanggal" value="{{ $tanggalInput }}"
                   class="border-none focus:ring-0 text-sm text-slate-700 font-bold"
                   onchange="this.form.submit()">
            <button type="submit" class="bg-orange-600 text-white p-2 rounded-lg hover:bg-orange-700 transition">
                <i class="fas fa-search"></i>
            </button>
        </form>
    </div>

    {{-- STATS CARDS --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
        <div class="bg-white p-6 rounded-2xl shadow-sm border-b-4 border-orange-500">
            <div class="flex justify-between items-center mb-4">
                <div class="p-2 bg-orange-50 text-orange-600 rounded-lg"><i class="fas fa-wallet"></i></div>
                <span class="text-[10px] font-bold text-slate-400 uppercase">Omzet Harian</span>
            </div>
            <h3 class="text-xl font-black text-slate-900">Rp {{ number_format($totalPenjualan, 0, ',', '.') }}</h3>
            <p class="text-[10px] text-slate-500 mt-1">{{ $jumlahTransaksi }} Transaksi Berhasil</p>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-sm border-b-4 border-red-500">
            <div class="flex justify-between items-center mb-4">
                <div class="p-2 bg-red-50 text-red-600 rounded-lg"><i class="fas fa-box"></i></div>
                <span class="text-[10px] font-bold text-slate-400 uppercase">Modal Terjual</span>
            </div>
            <h3 class="text-xl font-black text-slate-900">Rp {{ number_format($totalModal, 0, ',', '.') }}</h3>
            <p class="text-[10px] text-slate-500 mt-1">Estimasi Harga Beli</p>
        </div>

        <div class="bg-slate-900 p-6 rounded-2xl shadow-lg border-b-4 border-green-500">
            <div class="flex justify-between items-center mb-4">
                <div class="p-2 bg-green-500/20 text-green-400 rounded-lg"><i class="fas fa-chart-line"></i></div>
                <span class="text-[10px] font-bold text-slate-500 uppercase">Laba Bersih</span>
            </div>
            <h3 class="text-xl font-black text-green-400">Rp {{ number_format($totalKeuntungan, 0, ',', '.') }}</h3>
            <p class="text-[10px] text-slate-400 mt-1">Laba kotor harian</p>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-sm border-b-4 border-blue-500">
            <div class="flex justify-between items-center mb-4">
                <div class="p-2 bg-blue-50 text-blue-600 rounded-lg"><i class="fas fa-users-cog"></i></div>
                <span class="text-[10px] font-bold text-slate-400 uppercase">Total Piutang Aktif</span>
            </div>
            <h3 class="text-xl font-black text-blue-700">Rp {{ number_format($totalKasbonAktif, 0, ',', '.') }}</h3>
            <p class="text-[10px] text-slate-500 mt-1">Seluruh Anggota</p>
        </div>
    </div>

    {{-- RINCIAN KAS HARIAN --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
        <div class="bg-white p-4 rounded-xl shadow-sm border border-slate-100">
            <p class="text-[10px] font-bold text-slate-400 uppercase">Tunai (Cash)</p>
            <p class="text-sm font-bold text-slate-700">Rp {{ number_format($totalTunai, 0, ',', '.') }}</p>
        </div>
        <div class="bg-white p-4 rounded-xl shadow-sm border border-slate-100">
            <p class="text-[10px] font-bold text-slate-400 uppercase">QRIS / E-Wallet</p>
            <p class="text-sm font-bold text-slate-700">Rp {{ number_format($totalQRIS, 0, ',', '.') }}</p>
        </div>
        <div class="bg-white p-4 rounded-xl shadow-sm border border-slate-100">
            <p class="text-[10px] font-bold text-slate-400 uppercase">Transfer Bank</p>
            <p class="text-sm font-bold text-slate-700">Rp {{ number_format($totalTransfer, 0, ',', '.') }}</p>
        </div>
        <div class="bg-white p-4 rounded-xl shadow-sm border border-slate-100">
            <p class="text-[10px] font-bold text-slate-400 uppercase">Kasbon Hari Ini</p>
            <p class="text-sm font-bold text-red-500">Rp {{ number_format($totalKasbonHarian, 0, ',', '.') }}</p>
        </div>
    </div>

    {{-- GRAFIK SECTION --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200">
            <h4 class="font-bold text-slate-800 mb-4 italic text-sm">Tren Penjualan Bulanan ({{ date('Y') }})</h4>
            <canvas id="chartBulanan" height="100"></canvas>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200">
            <h4 class="font-bold text-slate-800 mb-4 italic text-sm">Perbandingan Tahunan</h4>
            <canvas id="chartTahunan" height="100"></canvas>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        {{-- LIST TRANSAKSI --}}
        <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-slate-200">
            <div class="p-6 border-b border-slate-100 flex items-center justify-between">
                <h4 class="font-bold text-slate-800 text-sm italic">Aktivitas Terakhir</h4>
            </div>
            <div class="overflow-x-auto p-4">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="text-[10px] text-slate-400 font-black uppercase border-b border-slate-50">
                            <th class="pb-3 px-2">Waktu</th>
                            <th class="pb-3">Kode</th>
                            <th class="pb-3">Metode</th>
                            <th class="pb-3 text-right">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @forelse($transaksiTerakhir as $trx)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="py-3 px-2 text-slate-400">{{ $trx->created_at->format('H:i') }}</td>
                            <td class="py-3 font-mono font-bold">{{ $trx->kode_transaksi }}</td>
                            <td class="py-3">
                                <span class="px-2 py-1 rounded text-[10px] font-bold uppercase
                                    {{ $trx->metode_pembayaran == 'cash' ? 'bg-green-100 text-green-700' :
                                       ($trx->metode_pembayaran == 'kasbon' ? 'bg-red-100 text-red-700' : 'bg-blue-100 text-blue-700') }}">
                                    {{ $trx->metode_pembayaran }}
                                </span>
                            </td>
                            <td class="py-3 text-right font-black">Rp {{ number_format($trx->total, 0, ',', '.') }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="py-10 text-center text-slate-400">No data available</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- PIUTANG TERBESAR --}}
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 flex flex-col">
            <div class="p-6 border-b border-slate-100">
                <h4 class="font-bold text-slate-800 text-sm italic">Piutang Terbesar</h4>
            </div>
            <div class="p-6 flex-1 space-y-6">
                @forelse($topHutang as $agt)
                <div class="flex items-center">
                    <div class="h-10 w-10 rounded-full bg-orange-600 flex items-center justify-center text-white font-bold">
                        {{ substr($agt->nama, 0, 1) }}
                    </div>
                    <div class="ml-4 flex-1">
                        <p class="text-sm font-bold text-slate-800">{{ $agt->nama }}</p>
                        <p class="text-[11px] text-red-600 font-black">Rp {{ number_format($agt->saldo_kasbon, 0, ',', '.') }}</p>
                    </div>
                    <i class="fas fa-exclamation-circle text-orange-400"></i>
                </div>
                @empty
                <p class="text-center text-slate-400 text-sm py-10">Tidak ada piutang aktif.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>

{{-- SCRIPT GRAFIK --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script defer src="{{ asset('js/chart.js') }}"></script>
<script>
    const ctxBulan = document.getElementById('chartBulanan').getContext('2d');
    new Chart(ctxBulan, {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
            datasets: [{
                label: 'Penjualan (Rp)',
                data: @json($dataGrafik),
                borderColor: '#ea580c',
                backgroundColor: 'rgba(234, 88, 12, 0.1)',
                fill: true,
                tension: 0.4
            }]
        }
    });

    const ctxTahun = document.getElementById('chartTahunan').getContext('2d');
    new Chart(ctxTahun, {
        type: 'bar',
        data: {
            labels: @json($grafikTahunan->pluck('tahun')),
            datasets: [{
                label: 'Omzet Tahunan',
                data: @json($grafikTahunan->pluck('total')),
                backgroundColor: '#0f172a',
                borderRadius: 8
            }]
        }
    });
</script>
@endsection
