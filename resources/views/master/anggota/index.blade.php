@extends('layouts.app', ['activePage' => 'master.anggota'])

@section('content')
<div class="p-4 md:p-6 min-h-screen bg-slate-50">
    {{-- Header Section --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h2 class="text-xl md:text-2xl font-black text-slate-800 tracking-tight uppercase">Data Anggota</h2>
            <p class="text-sm text-slate-500 font-medium">Manajemen data anggota dan monitoring saldo piutang.</p>
        </div>

        <a href="{{ route('master.anggota.create') }}"
           class="inline-flex items-center justify-center gap-2 px-6 py-3 bg-orange-600 hover:bg-orange-700 text-white font-bold rounded-2xl shadow-lg shadow-orange-200 transition-all active:scale-95 w-full sm:w-auto">
            <i class="fas fa-plus"></i>
            <span>Tambah Anggota</span>
        </a>
    </div>

    {{-- Search Card --}}
    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm mb-6">
        <form action="{{ route('master.anggota.index') }}" method="GET" class="flex flex-col md:flex-row gap-3">
            <div class="relative flex-1">
                <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-slate-400">
                    <i class="fas fa-search text-sm"></i>
                </span>
                <input type="text" name="search" value="{{ request('search') }}"
                    class="w-full pl-11 pr-4 py-3 rounded-xl border border-slate-200 focus:ring-4 focus:ring-orange-500/10 focus:border-orange-500 outline-none transition-all text-sm font-medium"
                    placeholder="Cari Nama, NIK, atau ID Anggota...">
            </div>
            <div class="flex gap-2">
                <button type="submit" class="px-8 py-3 bg-slate-800 text-white font-bold rounded-xl hover:bg-slate-900 transition-all text-sm shadow-md">Cari</button>
                @if(request('search'))
                    <a href="{{ route('master.anggota.index') }}" class="px-6 py-3 bg-slate-100 text-slate-600 font-bold rounded-xl hover:bg-slate-200 text-center text-sm transition-all">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
        {{-- MOBILE VIEW --}}
        <div class="md:hidden divide-y divide-slate-100">
            @forelse ($anggotas as $anggota)
            <div class="p-5 hover:bg-slate-50 transition-colors">
                <div class="flex justify-between items-start mb-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-orange-100 text-orange-600 flex items-center justify-center font-black text-sm uppercase">
                            {{ substr($anggota->nama, 0, 1) }}
                        </div>
                        <div>
                            <p class="font-bold text-slate-800 leading-none">{{ $anggota->nama }}</p>
                            <span class="text-[10px] font-mono text-slate-400 uppercase">{{ $anggota->no_anggota }}</span>
                        </div>
                    </div>
                    <span class="px-2.5 py-1 rounded-lg text-[10px] font-black {{ ($anggota->total_piutang ?? 0) > 0 ? 'bg-red-50 text-red-600' : 'bg-green-50 text-green-600' }}">
                        Rp {{ number_format($anggota->total_piutang ?? 0, 0, ',', '.') }}
                    </span>
                </div>
                <div class="flex gap-2">
                    <a href="{{ route('master.anggota.show', $anggota->id) }}" class="flex-1 py-2 bg-blue-50 text-blue-600 text-center rounded-lg text-xs font-bold border border-blue-100 uppercase tracking-widest">Riwayat</a>
                    <a href="{{ route('master.anggota.edit', $anggota->id) }}" class="w-10 h-9 flex items-center justify-center bg-slate-50 text-slate-600 rounded-lg border border-slate-200"><i class="fas fa-edit"></i></a>
                    <button onclick="confirmDelete('{{ $anggota->id }}', '{{ $anggota->nama }}')" class="w-10 h-9 flex items-center justify-center bg-red-50 text-red-600 rounded-lg border border-red-100"><i class="fas fa-trash"></i></button>
                </div>
                <form id="delete-form-{{ $anggota->id }}" action="{{ route('master.anggota.destroy', $anggota->id) }}" method="POST" class="hidden">@csrf @method('DELETE')</form>
            </div>
            @empty
                <div class="p-10 text-center text-slate-400 uppercase text-xs font-bold tracking-widest">Data Kosong</div>
            @endforelse
        </div>

        {{-- DESKTOP VIEW --}}
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/50 border-b border-slate-100">
                        <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase text-center w-16">No</th>
                        <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase">Informasi Anggota</th>
                        <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase">Kontak & Alamat</th>
                        <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase text-right">Saldo Kasbon</th>
                        <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @foreach ($anggotas as $index => $anggota)
                    <tr class="hover:bg-slate-50/50 transition-all group">
                        <td class="px-6 py-4 text-center text-xs font-bold text-slate-400">{{ $anggotas->firstItem() + $index }}</td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="h-10 w-10 rounded-xl bg-orange-600 text-white flex items-center justify-center font-bold uppercase shadow-md shadow-orange-100">
                                    {{ substr($anggota->nama, 0, 1) }}
                                </div>
                                <div class="flex flex-col">
                                    <span class="font-bold text-slate-700 text-sm group-hover:text-orange-600 transition-colors">{{ $anggota->nama }}</span>
                                    <span class="text-[10px] font-mono text-slate-400">{{ $anggota->no_anggota }}</span>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex flex-col gap-1 text-[11px]">
                                <span class="text-slate-600 font-medium"><i class="fab fa-whatsapp text-green-500 mr-1.5"></i>{{ $anggota->no_hp ?? '-' }}</span>
                                <span class="text-slate-400 truncate w-48"><i class="fas fa-map-marker-alt mr-1.5"></i>{{ $anggota->alamat ?? '-' }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <span class="font-black text-sm {{ ($anggota->total_piutang ?? 0) > 0 ? 'text-red-600' : 'text-green-600' }}">
                                Rp {{ number_format($anggota->total_piutang ?? 0, 0, ',', '.') }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex justify-center items-center gap-2">
                                <a href="{{ route('master.anggota.show', $anggota->id) }}" class="flex items-center gap-2 px-3 py-1.5 bg-blue-50 text-blue-600 rounded-lg hover:bg-blue-600 hover:text-white border border-blue-100 transition-all text-[10px] font-black uppercase tracking-wider shadow-sm">
                                    <i class="fas fa-history"></i> Riwayat
                                </a>
                                <button onclick="openReportModal('{{ $anggota->id }}', '{{ $anggota->nama }}')"
                                        class="h-8 w-8 flex items-center justify-center text-purple-600 bg-purple-50 hover:bg-purple-600 hover:text-white rounded-lg border border-purple-100 transition-all">
                                    <i class="fas fa-file-pdf text-xs"></i>
                                </button>
                                <div class="w-[1px] h-4 bg-slate-200 mx-1"></div>
                                <a href="{{ route('master.anggota.edit', $anggota->id) }}" class="h-8 w-8 flex items-center justify-center text-amber-500 bg-amber-50 hover:bg-amber-500 hover:text-white rounded-lg border border-amber-100 transition-all"><i class="fas fa-edit text-xs"></i></a>
                                <button onclick="confirmDelete('{{ $anggota->id }}', '{{ $anggota->nama }}')" class="h-8 w-8 flex items-center justify-center text-red-600 bg-red-50 hover:bg-red-600 hover:text-white rounded-lg border border-red-100 transition-all"><i class="fas fa-trash text-xs"></i></button>
                                <form id="delete-form-{{ $anggota->id }}" action="{{ route('master.anggota.destroy', $anggota->id) }}" method="POST" class="hidden">@csrf @method('DELETE')</form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($anggotas->hasPages())
        <div class="px-6 py-5 bg-slate-50/50 border-t border-slate-100 flex flex-col md:flex-row justify-between items-center gap-4">
            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Data {{ $anggotas->firstItem() }}-{{ $anggotas->lastItem() }} Dari {{ $anggotas->total() }}</p>
            <div class="custom-pagination">{{ $anggotas->links() }}</div>
        </div>
        @endif
    </div>
</div>

{{-- Modal Pilih Tanggal (Gunakan Tailwind) --}}
<div id="modalReport" class="fixed inset-0 z-50 hidden overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen px-4">
        <div class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm"></div>
        <div class="bg-white rounded-3xl p-6 w-full max-w-md relative shadow-2xl">
            <h3 class="text-xl font-black text-slate-800 mb-2 uppercase">Cetak Laporan PDF</h3>
            <p id="modalMemberName" class="text-sm text-slate-500 mb-6 font-medium"></p>

            <form action="{{ route('master.anggota.report-pdf') }}" method="GET" target="_blank">
                <input type="hidden" name="anggota_id" id="modalMemberId">

                <div class="space-y-4">
                    <div>
                        <label class="text-[10px] font-black uppercase text-slate-400">Mulai Tanggal</label>
                        <input type="date" name="start_date" class="w-full mt-1 px-4 py-3 rounded-xl border border-slate-200 focus:ring-4 focus:ring-orange-500/10 outline-none">
                    </div>
                    <div>
                        <label class="text-[10px] font-black uppercase text-slate-400">Sampai Tanggal</label>
                        <input type="date" name="end_date" class="w-full mt-1 px-4 py-3 rounded-xl border border-slate-200 focus:ring-4 focus:ring-orange-500/10 outline-none">
                    </div>
                    <p class="text-[10px] text-orange-600 font-bold italic">* Kosongkan tanggal untuk mendownload semua riwayat.</p>
                </div>

                <div class="flex gap-3 mt-8">
                    <button type="button" onclick="closeReportModal()" class="flex-1 py-3 bg-slate-100 text-slate-600 font-bold rounded-xl uppercase text-xs tracking-widest">Batal</button>
                    <button type="submit" class="flex-1 py-3 bg-orange-600 text-white font-bold rounded-xl uppercase text-xs tracking-widest shadow-lg shadow-orange-200">Download PDF</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function openReportModal(id, name) {
        document.getElementById('modalMemberId').value = id;
        document.getElementById('modalMemberName').innerText = "Anggota: " + name;
        document.getElementById('modalReport').classList.remove('hidden');
    }
    function closeReportModal() {
        document.getElementById('modalReport').classList.add('hidden');
    }
</script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function confirmDelete(id, name) {
        Swal.fire({
            title: 'Hapus Anggota?',
            html: `Anda akan menghapus <b class="text-red-600">${name}</b>.`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal',
            reverseButtons: true,
            customClass: { popup: 'rounded-3xl', confirmButton: 'rounded-xl px-5 py-2.5', cancelButton: 'rounded-xl px-5 py-2.5' }
        }).then((result) => { if (result.isConfirmed) document.getElementById('delete-form-' + id).submit(); });
    }

    @if(session('success'))
        Swal.fire({ toast: true, position: 'top-end', showConfirmButton: false, timer: 3000, icon: 'success', title: "{{ session('success') }}" });
    @endif

    @if(session('error'))
        Swal.fire({ icon: 'error', title: 'Akses Ditolak', text: "{{ session('error') }}", customClass: { popup: 'rounded-3xl' } });
    @endif
</script>
@endsection
