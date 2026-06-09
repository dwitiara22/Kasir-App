@extends('layouts.app', ['activePage' => 'master.anggota'])

@section('content')
<div class="p-6 min-h-screen bg-slate-100">
    <div class="max-w-6xl mx-auto">

        {{-- Header & Action Buttons --}}
        <div class="flex flex-col md:flex-row md:items-center justify-between mb-6 gap-4">
            <div class="flex items-center gap-4">
                <a href="{{ route('master.anggota.index') }}" class="w-10 h-10 bg-white rounded-xl flex items-center justify-center text-slate-500 shadow-sm border border-slate-200 hover:bg-slate-50 transition-all">
                    <i class="fas fa-arrow-left"></i>
                </a>
                <div>
                    <h2 class="text-2xl font-black text-slate-800 uppercase tracking-tight">Aktivitas Belanja</h2>
                    <p class="text-sm text-slate-500 font-medium">
                        Anggota: <span class="text-blue-600">{{ $anggota->nama }}</span> — No: {{ $anggota->no_anggota }}
                    </p>
                </div>
            </div>

            {{-- Tombol Bayar Semua Hutang --}}
            @if($sisaHutang > 0)
            <button type="button"
                onclick="openGlobalPaymentModal({{ $anggota->id }}, {{ $sisaHutang }})"
                class="bg-red-600 hover:bg-red-700 text-white px-6 py-3 rounded-2xl font-black uppercase text-xs tracking-widest shadow-xl shadow-red-200 transition-all flex items-center justify-center gap-2">
                <i class="fas fa-money-bill-wave"></i>
                Bayar Semua Hutang (Rp {{ number_format($sisaHutang, 0, ',', '.') }})
            </button>
            @endif
        </div>

        {{-- Statistik Cards --}}
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
                <div class="flex justify-between items-start mb-2">
                    <p class="text-[10px] font-black text-slate-400 uppercase">Total Transaksi</p>
                    <i class="fas fa-shopping-bag text-slate-300"></i>
                </div>
                <p class="text-2xl font-bold text-slate-800">{{ $totalBelanja }} <span class="text-xs font-normal text-slate-400">Kali</span></p>
            </div>
            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
                <div class="flex justify-between items-start mb-2">
                    <p class="text-[10px] font-black text-slate-400 uppercase">Akumulasi Belanja</p>
                    <i class="fas fa-wallet text-slate-300"></i>
                </div>
                <p class="text-2xl font-bold text-blue-600">Rp {{ number_format($totalNominalBelanja, 0, ',', '.') }}</p>
            </div>
            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
                <div class="flex justify-between items-start mb-2">
                    <p class="text-[10px] font-black text-slate-400 uppercase">Total Kasbon</p>
                    <i class="fas fa-file-invoice-dollar text-slate-300"></i>
                </div>
                <p class="text-2xl font-bold text-orange-600">{{ $totalKasbon }} <span class="text-xs font-normal text-slate-400">Kali</span></p>
            </div>
            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm border-l-4 border-l-red-500">
                <div class="flex justify-between items-start mb-2">
                    <p class="text-[10px] font-black text-slate-400 uppercase">Sisa Hutang</p>
                    <i class="fas fa-exclamation-circle text-red-300"></i>
                </div>
                <p class="text-2xl font-bold text-red-600">Rp {{ number_format($sisaHutang, 0, ',', '.') }}</p>
            </div>
        </div>

        {{-- Filter & Status Info --}}
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm mb-6">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <form action="{{ route('master.anggota.show', $anggota->id) }}" method="GET" class="flex flex-wrap items-end gap-3">
                    <div class="w-full md:w-40">
                        <label class="text-[10px] font-bold text-slate-400 uppercase mb-1 block ml-1">Dari Tanggal</label>
                        <input type="date" name="start_date" value="{{ request('start_date') }}" class="w-full py-2 px-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 transition-all">
                    </div>
                    <div class="w-full md:w-40">
                        <label class="text-[10px] font-bold text-slate-400 uppercase mb-1 block ml-1">Sampai Tanggal</label>
                        <input type="date" name="end_date" value="{{ request('end_date') }}" class="w-full py-2 px-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 transition-all">
                    </div>
                    <div class="flex gap-2">
                        <button type="submit" class="bg-slate-800 text-white px-5 py-2 rounded-xl text-sm font-bold hover:bg-slate-700 shadow-lg shadow-slate-200 transition-all">
                            <i class="fas fa-filter mr-1"></i> Filter
                        </button>
                        <a href="{{ route('master.anggota.show', $anggota->id) }}" class="bg-slate-100 text-slate-500 px-5 py-2 rounded-xl text-sm font-bold hover:bg-slate-200 transition-all">
                            <i class="fas fa-sync-alt"></i>
                        </a>
                    </div>
                </form>

                <div class="text-right">
                    <p class="text-[10px] font-bold text-slate-400 uppercase mb-1">Periode Data:</p>
                    <span class="inline-flex items-center px-3 py-1 bg-blue-50 text-blue-700 rounded-full text-xs font-bold border border-blue-100">
                        <i class="far fa-calendar-alt mr-2"></i>
                        @if(request('start_date') && request('end_date'))
                            {{ \Carbon\Carbon::parse(request('start_date'))->format('d M Y') }} - {{ \Carbon\Carbon::parse(request('end_date'))->format('d M Y') }}
                        @elseif(request('start_date'))
                            Sejak {{ \Carbon\Carbon::parse(request('start_date'))->format('d M Y') }}
                        @else
                            Semua Waktu
                        @endif
                    </span>
                </div>
            </div>
        </div>

        {{-- Tabel Riwayat --}}
        <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-slate-50 border-b border-slate-100">
                        <tr>
                            <th class="p-4 text-[11px] font-black text-slate-500 uppercase w-12 text-center">No</th>
                            <th class="p-4 text-[11px] font-black text-slate-500 uppercase">Waktu & Kode</th>
                            <th class="p-4 text-[11px] font-black text-slate-500 uppercase">Metode</th>
                            <th class="p-4 text-[11px] font-black text-slate-500 uppercase text-right">Total Belanja</th>
                            <th class="p-4 text-[11px] font-black text-slate-500 uppercase text-right">Sisa Tagihan</th>
                            <th class="p-4 text-[11px] font-black text-slate-500 uppercase text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @forelse($transaksis as $index => $t)
                        <tr class="hover:bg-slate-50/80 transition-colors group">
                            <td class="p-4 text-sm font-bold text-slate-400 text-center">
                                {{ $transaksis->firstItem() + $index }}
                            </td>
                            <td class="p-4">
                                <div class="text-[10px] text-blue-500 font-bold uppercase tracking-wider mb-0.5">#{{ $t->kode_transaksi }}</div>
                                <div class="font-bold text-slate-700 text-sm">{{ $t->created_at->format('d M Y') }}</div>
                                <div class="text-[10px] text-slate-400 font-medium italic">{{ $t->created_at->format('H:i') }} WIB</div>
                            </td>
                            <td class="p-4">
                                <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase
                                    {{ $t->metode_pembayaran == 'kasbon' ? 'bg-orange-100 text-orange-600' : 'bg-green-100 text-green-600' }}">
                                    <i class="fas {{ $t->metode_pembayaran == 'kasbon' ? 'fa-clock' : 'fa-check' }} mr-1"></i>
                                    {{ $t->metode_pembayaran }}
                                </span>
                            </td>
                            <td class="p-4 text-right">
                                <span class="font-bold text-slate-400 text-xs line-through block">Rp {{ number_format($t->total, 0, ',', '.') }}</span>
                                <span class="font-black text-slate-800 text-sm">Total Belanja</span>
                            </td>
                            <td class="p-4 text-right">
                                @if($t->metode_pembayaran == 'kasbon')
                                    @php $ksb = $anggota->kasbons->where('transaksi_id', $t->id)->first(); @endphp
                                    @if($ksb && $ksb->status == 'lunas')
                                        <span class="text-green-600 font-black text-sm uppercase italic">Lunas</span>
                                    @elseif($ksb)
                                        <span class="text-red-600 font-black text-sm">Rp {{ number_format($ksb->sisa, 0, ',', '.') }}</span>
                                        <div class="text-[9px] text-red-400 font-bold uppercase">Wajib Bayar</div>
                                    @endif
                                @else
                                    <span class="text-slate-300 text-xs">—</span>
                                @endif
                            </td>
                            <td class="p-4 text-center">
                                @if($t->metode_pembayaran == 'kasbon')
                                    @if($ksb && $ksb->status == 'lunas')
                                        <div class="flex flex-col items-center justify-center">
                                            <i class="fas fa-check-circle text-green-500 text-lg"></i>
                                        </div>
                                    @elseif($ksb)
                                        <button type="button"
                                            onclick="openSinglePaymentModal({{ $ksb->id }}, {{ $ksb->sisa }}, '{{ $t->kode_transaksi }}')"
                                            class="bg-white border-2 border-red-500 text-red-600 px-4 py-2 rounded-xl text-[10px] font-black uppercase transition-all hover:bg-red-500 hover:text-white shadow-sm">
                                            Bayar Nota
                                        </button>
                                    @endif
                                @else
                                    <span class="px-3 py-1 bg-slate-100 text-slate-400 rounded-lg text-[9px] font-black uppercase tracking-widest">Selesai</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="p-20 text-center">
                                <div class="flex flex-col items-center">
                                    <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mb-4">
                                        <i class="fas fa-calendar-times text-slate-200 text-2xl"></i>
                                    </div>
                                    <p class="text-slate-500 font-bold uppercase text-xs tracking-widest">Tidak Ada Data</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($transaksis->hasPages())
            <div class="p-5 bg-slate-50 border-t border-slate-100 flex justify-between items-center">
                <p class="text-[10px] font-bold text-slate-400 uppercase">Menampilkan {{ $transaksis->count() }} data dari total {{ $transaksis->total() }}</p>
                {{ $transaksis->links() }}
            </div>
            @endif
        </div>
    </div>
</div>

{{-- MODAL PEMBAYARAN --}}
<div id="modalPayment" class="fixed inset-0 z-50 hidden overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 transition-opacity bg-slate-900/60 backdrop-blur-sm" onclick="closePaymentModal()"></div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen">&#8203;</span>

        <div class="inline-block overflow-hidden text-left align-bottom transition-all transform bg-white rounded-3xl shadow-2xl sm:my-8 sm:align-middle sm:max-w-md sm:w-full">
            <form id="paymentForm" method="POST">
                @csrf
                <div class="p-8">
                    <div class="flex justify-between items-start mb-6">
                        <div>
                            <h3 id="modal_title" class="text-xl font-black text-slate-800 uppercase tracking-tight">Pembayaran</h3>
                            <p id="modal_subtitle" class="text-xs text-slate-400 font-bold uppercase mt-1"></p>
                        </div>
                        <button type="button" onclick="closePaymentModal()" class="text-slate-300 hover:text-slate-500">
                            <i class="fas fa-times text-lg"></i>
                        </button>
                    </div>

                    <div class="bg-blue-50 border border-blue-100 rounded-2xl p-4 mb-6 text-center">
                        <p class="text-[10px] font-black text-blue-400 uppercase mb-1">Sisa Tagihan Nota Ini</p>
                        <p class="text-3xl font-black text-blue-600" id="modal_sisa_text"></p>
                    </div>

                    <div class="space-y-4">
                        <div>
                            <label class="text-[10px] font-black text-slate-400 uppercase ml-1 mb-2 block">Mau Bayar Berapa?</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <span class="text-slate-400 font-bold">Rp</span>
                                </div>
                                <input type="number" name="jumlah_bayar" id="input_jumlah_bayar" required
                                    class="block w-full pl-12 pr-4 py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl text-lg font-black text-slate-700 focus:bg-white focus:border-blue-500 focus:ring-0 transition-all"
                                    placeholder="0">
                            </div>
                            <p class="text-[9px] text-slate-400 mt-2 ml-1">
                                <i class="fas fa-info-circle mr-1"></i>
                                Masukkan nominal (Contoh: hutang 32.000, bayar 15.000 saja dulu).
                            </p>
                        </div>

                        <div class="grid grid-cols-2 gap-2">
                            <button type="button" onclick="setFullAmount()"
                                class="py-2 px-4 bg-green-50 text-green-600 rounded-xl text-[10px] font-black uppercase hover:bg-green-100 transition-colors">
                                <i class="fas fa-check-double mr-1"></i> Bayar Lunas
                            </button>
                            <button type="button" onclick="document.getElementById('input_jumlah_bayar').value = ''"
                                class="py-2 px-4 bg-slate-50 text-slate-500 rounded-xl text-[10px] font-black uppercase hover:bg-slate-100 transition-colors">
                                <i class="fas fa-eraser mr-1"></i> Bersihkan
                            </button>
                        </div>
                    </div>
                </div>

                <div class="p-6 bg-slate-50 border-t border-slate-100 flex gap-3">
                    <button type="button" onclick="closePaymentModal()" class="flex-1 py-4 text-sm font-bold text-slate-500">Batal</button>
                    <button type="submit" class="flex-[2] py-4 bg-slate-800 hover:bg-slate-900 text-white rounded-2xl text-sm font-black uppercase tracking-widest shadow-lg transition-all">
                        Konfirmasi Bayar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    let currentTotalTagihan = 0;

    function openSinglePaymentModal(kasbonId, sisa, kode) {
        setupModal(
            `/master/kasbon/bayar/${kasbonId}`,
            'Bayar Cicilan Nota',
            `Nota: #${kode}`,
            sisa
        );
    }

    function openGlobalPaymentModal(anggotaId, totalHutang) {
        setupModal(
            `/master/anggota/${anggotaId}/bayar-semua`,
            'Bayar Borongan',
            'Pembayaran untuk seluruh nota kasbon',
            totalHutang
        );
    }

    function setupModal(actionUrl, title, subtitle, amount) {
        currentTotalTagihan = amount;
        document.getElementById('paymentForm').action = actionUrl;
        document.getElementById('modal_title').innerText = title;
        document.getElementById('modal_subtitle').innerText = subtitle;
        document.getElementById('modal_sisa_text').innerText = 'Rp ' + new Intl.NumberFormat('id-ID').format(amount);

        const input = document.getElementById('input_jumlah_bayar');
        input.value = amount; // Awalnya isi full, tapi bisa dihapus manual untuk bayar separuh
        input.max = amount;

        document.getElementById('modalPayment').classList.remove('hidden');
    }

    function closePaymentModal() {
        document.getElementById('modalPayment').classList.add('hidden');
    }

    function setFullAmount() {
        document.getElementById('input_jumlah_bayar').value = currentTotalTagihan;
    }

    window.addEventListener('keydown', (e) => { if (e.key === 'Escape') closePaymentModal(); });
</script>
<script>
    // Alert untuk Notifikasi Sukses
    @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'TRANSAKSI BERHASIL',
            // Kita bungkus pesan di dalam div agar styling lebih rapi
            html: `
                <div class="mt-2 p-4 bg-slate-50 rounded-2xl border border-slate-100">
                    <p class="text-slate-600 font-bold uppercase text-xs tracking-widest mb-1">Status Tagihan:</p>
                    <p class="text-lg font-black text-slate-800">{{ session('success') }}</p>
                </div>
            `,
            showConfirmButton: true,
            confirmButtonColor: '#1e293b', // warna slate-800 sesuai tema Anda
            confirmButtonText: 'Selesai',
            background: '#ffffff',
            customClass: {
                popup: 'rounded-3xl',
                title: 'font-black text-slate-800 uppercase tracking-tight',
                confirmButton: 'rounded-xl px-10 py-3 font-bold uppercase text-[10px] tracking-widest'
            }
        });
    @endif

    // Alert untuk Notifikasi Error
    @if(session('error'))
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: "{{ session('error') }}",
            confirmButtonColor: '#ef4444',
            customClass: {
                popup: 'rounded-3xl',
                confirmButton: 'rounded-xl px-10 py-3 font-bold uppercase text-[10px]'
            }
        });
    @endif
</script>
@endsection
