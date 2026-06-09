@extends('layouts.app', ['activePage' => 'master.produk'])

@section('content')
<div class="p-4 md:p-6 min-h-screen bg-slate-50">

    {{-- 1. Header & Button --}}
<div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-6">
    <div>
        <h2 class="text-xl md:text-2xl font-bold text-slate-800 tracking-tight">Inventaris Produk</h2>
        <p class="text-sm text-slate-500">Pantau stok dan nilai modal barang koperasi secara real-time.</p>
    </div>

    <div class="flex flex-wrap items-center gap-2 w-full lg:w-auto">
        <!-- Tombol Import -->
        <button type="button" onclick="openModalImport()"
           class="inline-flex items-center justify-center gap-2 px-4 py-3 bg-emerald-100 hover:bg-emerald-200 text-emerald-700 font-semibold rounded-xl transition-all active:scale-95 flex-1 sm:flex-none">
            <i class="fas fa-file-import"></i>
            <span>Import</span>
        </button>

        <!-- Tombol Export -->
        <a href="{{ route('master.produk.export') }}"
           class="inline-flex items-center justify-center gap-2 px-4 py-3 bg-amber-100 hover:bg-amber-200 text-amber-700 font-semibold rounded-xl transition-all active:scale-95 flex-1 sm:flex-none">
            <i class="fas fa-file-export"></i>
            <span>Export</span>
        </a>

        <!-- Tombol Tambah Produk -->
        <a href="{{ route('master.produk.create') }}"
           class="inline-flex items-center justify-center gap-2 px-5 py-3 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl shadow-lg shadow-blue-200 transition-all active:scale-95 w-full sm:w-auto">
            <i class="fas fa-plus text-sm"></i>
            <span>Tambah Produk</span>
        </a>
    </div>
</div>

    {{-- 2. Statistik Widget --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm border-l-4 border-l-rose-500 hover:shadow-md transition-shadow">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-rose-50 text-rose-600 rounded-xl flex items-center justify-center">
                    <i class="fas fa-boxes-stacked text-xl"></i>
                </div>
                <div>
                    <p class="text-[10px] uppercase font-bold text-slate-400 tracking-wider">Total Modal Aset</p>
                    <h3 class="text-xl font-black text-slate-800">Rp {{ number_format($totalModal, 0, ',', '.') }}</h3>
                </div>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm border-l-4 border-l-blue-500 hover:shadow-md transition-shadow">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center">
                    <i class="fas fa-hand-holding-dollar text-xl"></i>
                </div>
                <div>
                    <p class="text-[10px] uppercase font-bold text-slate-400 tracking-wider">Potensi Omzet</p>
                    <h3 class="text-xl font-black text-slate-800">Rp {{ number_format($potensiOmzet, 0, ',', '.') }}</h3>
                </div>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm border-l-4 border-l-emerald-500 hover:shadow-md transition-shadow">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-emerald-50 text-emerald-600 rounded-xl flex items-center justify-center">
                    <i class="fas fa-chart-line text-xl"></i>
                </div>
                <div>
                    <p class="text-[10px] uppercase font-bold text-slate-400 tracking-wider">Potensi Laba</p>
                    <h3 class="text-xl font-black text-emerald-600">Rp {{ number_format($potensiMargin, 0, ',', '.') }}</h3>
                </div>
            </div>
        </div>
    </div>

    {{-- 3. Filter Search --}}
    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm mb-6">
        <form action="{{ route('master.produk.index') }}" method="GET" class="flex flex-col md:flex-row gap-3">
            <div class="relative flex-1">
                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400">
                    <i class="fas fa-search text-sm"></i>
                </span>
                <input type="text" name="search" value="{{ request('search') }}"
                    class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-200 focus:ring-4 focus:ring-blue-500/10 focus:border-blue-600 outline-none transition-all text-sm"
                    placeholder="Cari nama produk atau scan barcode...">
            </div>
            <div class="flex gap-2">
                <button type="submit" class="flex-1 md:flex-none px-8 py-2.5 bg-slate-900 text-white font-bold rounded-xl hover:bg-black transition-all text-sm shadow-md">
                    Cari
                </button>
                @if(request('search'))
                    <a href="{{ route('master.produk.index') }}" class="px-6 py-2.5 bg-slate-100 text-slate-600 font-bold rounded-xl hover:bg-slate-200 text-center text-sm">Reset</a>
                @endif
            </div>
        </form>
    </div>

    {{-- 4. Tabel Inventaris --}}
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200">
                        <th class="px-6 py-4 text-[11px] font-bold text-slate-500 uppercase tracking-wider text-center w-16">No</th>
                        <th class="px-6 py-4 text-[11px] font-bold text-slate-500 uppercase tracking-wider">Produk & Barcode</th>
                        <th class="px-6 py-4 text-[11px] font-bold text-slate-500 uppercase tracking-wider text-right">Hrg Modal</th>
                        <th class="px-6 py-4 text-[11px] font-bold text-slate-500 uppercase tracking-wider text-right">Hrg Jual</th>
                        <th class="px-6 py-4 text-[11px] font-bold text-slate-500 uppercase tracking-wider text-center">Stok</th>
                        <th class="px-6 py-4 text-[11px] font-bold text-slate-500 uppercase tracking-wider text-right">Subtotal Modal</th>
                        <th class="px-6 py-4 text-[11px] font-bold text-slate-500 uppercase tracking-wider text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($produks as $index => $produk)
                    <tr class="hover:bg-slate-50/80 transition-colors group {{ $produk->stok <= 0 ? 'bg-red-50/30' : '' }}">
                        <td class="px-6 py-4 text-center text-sm font-medium text-slate-400">
                            {{ $produks->firstItem() + $index }}
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex flex-col">
                                <span class="font-bold text-slate-700 group-hover:text-blue-600 transition-colors">{{ $produk->nama_produk }}</span>
                                <span class="text-[10px] font-mono text-slate-400 bg-slate-100 px-1.5 py-0.5 rounded w-fit mt-1 uppercase">
                                    <i class="fas fa-barcode mr-1"></i>{{ $produk->barcode }}
                                </span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-right text-sm text-slate-500">
                            {{ number_format($produk->harga_beli, 0, ',', '.') }}
                        </td>
                        <td class="px-6 py-4 text-right">
                            <span class="font-bold text-sm text-blue-600">Rp {{ number_format($produk->harga_jual, 0, ',', '.') }}</span>
                        </td>
                        <td class="px-6 py-4 text-center">
                            @if($produk->stok <= 0)
                                <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-[10px] font-black bg-red-600 text-white uppercase tracking-tighter">
                                    Habis
                                </span>
                            @else
                                <div class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-black {{ $produk->stok <= $produk->min_stok ? 'bg-orange-50 text-orange-600 border border-orange-100' : 'bg-slate-50 text-slate-700 border border-slate-100' }}">
                                    {{ $produk->stok }} <span class="ml-1 font-normal opacity-60">{{ $produk->satuan }}</span>
                                </div>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right">
                            <span class="text-sm font-bold text-slate-600">
                                {{ number_format($produk->stok * $produk->harga_beli, 0, ',', '.') }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <div class="flex justify-center gap-1.5">
                                {{-- Tombol Tambah Stok --}}
                                <button type="button"
                                    onclick="openStockModal('{{ $produk->id }}', '{{ $produk->nama_produk }}', {{ $produk->stok }}, '{{ $produk->satuan }}')"
                                    class="h-9 w-9 flex items-center justify-center text-emerald-600 hover:bg-emerald-50 rounded-xl transition-all shadow-sm border border-emerald-100" title="Tambah Stok">
                                    <i class="fas fa-plus-circle text-sm"></i>
                                </button>

                                <a href="{{ route('master.produk.edit', $produk->id) }}" class="h-9 w-9 flex items-center justify-center text-blue-600 hover:bg-blue-50 rounded-xl transition-all" title="Edit">
                                    <i class="fas fa-edit text-sm"></i>
                                </a>

                                <button type="button" onclick="confirmDelete('{{ $produk->id }}', '{{ $produk->nama_produk }}')" class="h-9 w-9 flex items-center justify-center text-red-600 hover:bg-red-50 rounded-xl transition-all" title="Hapus">
                                    <i class="fas fa-trash text-sm"></i>
                                </button>

                                <form id="delete-form-{{ $produk->id }}" action="{{ route('master.produk.destroy', $produk->id) }}" method="POST" class="hidden">
                                    @csrf @method('DELETE')
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-20 text-center">
                            <div class="flex flex-col items-center">
                                <div class="w-16 h-16 bg-slate-100 rounded-full flex items-center justify-center text-slate-300 mb-4">
                                    <i class="fas fa-box-open text-2xl"></i>
                                </div>
                                <p class="text-slate-400 italic text-sm">Data produk tidak ditemukan atau masih kosong.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($produks->hasPages())
        <div class="px-6 py-4 bg-slate-50 border-t border-slate-200">
            {{ $produks->appends(['search' => request('search')])->links() }}
        </div>
        @endif
    </div>
</div>

{{-- Tambahkan Modal Import --}}
<div id="modalImport" class="fixed inset-0 bg-slate-900/60 hidden items-center justify-center z-[9999] p-4 backdrop-blur-sm">
    <div class="bg-white rounded-3xl w-full max-w-md p-8 shadow-2xl transform transition-all">
        <div class="flex justify-between items-center mb-6">
            <h3 class="text-xl font-bold text-slate-800">Import Data Produk</h3>
            <button onclick="closeModalImport()" class="w-10 h-10 flex items-center justify-center rounded-full hover:bg-slate-100 text-slate-400 transition-colors">
                <i class="fas fa-times text-lg"></i>
            </button>
        </div>

        <form action="{{ route('master.produk.import') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-6">
                <label class="block text-sm font-bold text-slate-700 mb-3">Pilih File Excel / CSV</label>
                <div class="relative group">
                    <input type="file" name="file" required 
                        class="w-full text-sm text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-bold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 border border-slate-200 rounded-2xl p-2 cursor-pointer transition-all">
                </div>
                <p class="text-[11px] text-slate-400 mt-3 italic">*Gunakan format .xlsx atau .csv agar data terbaca sistem.</p>
            </div>

            <div class="flex flex-col gap-3">
                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white py-3.5 rounded-xl font-bold shadow-lg shadow-blue-200 transition-all active:scale-95">
                    Mulai Unggah Data
                </button>
                <button type="button" onclick="closeModalImport()" class="w-full bg-slate-100 hover:bg-slate-200 text-slate-600 py-3.5 rounded-xl font-bold transition-all">
                    Batalkan
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Script untuk buka/tutup modal --}}
<script>
    function openModalImport() {
        const modal = document.getElementById('modalImport');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.style.overflow = 'hidden'; // Kunci scroll layar belakang
    }

    function closeModalImport() {
        const modal = document.getElementById('modalImport');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        document.body.style.overflow = 'auto'; // Aktifkan scroll kembali
    }

    // Menutup modal jika klik di area luar modal
    window.onclick = function(event) {
        const modal = document.getElementById('modalImport');
        if (event.target == modal) {
            closeModalImport();
        }
    }
</script>


{{-- MODAL TAMBAH STOK --}}
<div id="modalStock" class="fixed inset-0 z-50 hidden overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen px-4">
        <div class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm transition-opacity" onclick="toggleModalStock()"></div>
        <div class="relative bg-white rounded-[2rem] shadow-2xl max-w-md w-full p-8 transform transition-all border border-slate-100">
            <div class="flex flex-col items-center mb-6">
                <div class="w-16 h-16 bg-emerald-50 text-emerald-600 rounded-2xl flex items-center justify-center mb-4">
                    <i class="fas fa-cubes-stacked text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-slate-800">Tambah Stok Barang</h3>
                <p id="label_nama_produk" class="text-sm text-slate-500 font-medium text-center mt-1"></p>
            </div>

            <form id="formAddStock" method="POST">
                @csrf
                @method('PATCH')
                <div class="space-y-4">
                    <div class="grid grid-cols-2 gap-3">
                        <div class="bg-slate-50 p-4 rounded-2xl border border-slate-100 flex flex-col items-center">
                            <span class="text-[10px] uppercase font-bold text-slate-400 mb-1">Stok Awal</span>
                            <span id="label_stok_sekarang" class="text-lg font-black text-slate-700">0</span>
                        </div>
                        <div class="bg-blue-50 p-4 rounded-2xl border border-blue-100 flex flex-col items-center">
                            <span class="text-[10px] uppercase font-bold text-blue-400 mb-1">Stok Akhir</span>
                            <span id="label_stok_akhir" class="text-lg font-black text-blue-700">0</span>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Jumlah Tambahan</label>
                        <input type="number" name="jumlah_tambah" id="input_jumlah_tambah" required min="1"
                            class="w-full px-5 py-4 bg-white rounded-2xl border-2 border-slate-100 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/5 outline-none transition-all text-xl font-black text-slate-800"
                            placeholder="Contoh: 10" oninput="calculateStock()">
                    </div>
                </div>

                <div class="flex gap-3 mt-8">
                    <button type="button" onclick="toggleModalStock()" class="flex-1 py-4 text-sm font-bold text-slate-500 hover:bg-slate-50 rounded-2xl transition-all">Batal</button>
                    <button type="submit" class="flex-1 py-4 bg-emerald-600 text-white text-sm font-bold rounded-2xl shadow-lg shadow-emerald-200 hover:bg-emerald-700 active:scale-95 transition-all">Simpan Stok</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- SweetAlert2 JS --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    let currentStockBase = 0;
    let productUnit = '';

    // Logic Modal Tambah Stok
    function openStockModal(id, nama, stok, satuan) {
        const form = document.getElementById('formAddStock');
        // Pastikan route ini sesuai dengan route PATCH di web.php anda
        form.action = `/master/produk/${id}/add-stock`;

        currentStockBase = parseInt(stok);
        productUnit = satuan;

        document.getElementById('label_nama_produk').innerText = nama;
        document.getElementById('label_stok_sekarang').innerText = `${stok} ${satuan}`;
        document.getElementById('label_stok_akhir').innerText = `${stok} ${satuan}`;
        document.getElementById('input_jumlah_tambah').value = '';

        const modal = document.getElementById('modalStock');
        modal.classList.remove('hidden');
        document.getElementById('input_jumlah_tambah').focus();
    }

    function calculateStock() {
        const inputTambah = document.getElementById('input_jumlah_tambah').value;
        const addValue = inputTambah ? parseInt(inputTambah) : 0;
        const total = currentStockBase + addValue;

        document.getElementById('label_stok_akhir').innerText = `${total} ${productUnit}`;
    }

    function toggleModalStock() {
        document.getElementById('modalStock').classList.add('hidden');
    }

    // 1. Notifikasi Sukses
    @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: "{!! session('success') !!}",
            showConfirmButton: false,
            timer: 2000,
            customClass: { popup: 'rounded-3xl' }
        });
    @endif

    // 2. Notifikasi Error/Gagal
    @if(session('error'))
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: "{!! session('error') !!}",
            customClass: { popup: 'rounded-3xl' }
        });
    @endif

    // 3. Konfirmasi Hapus
    function confirmDelete(id, name) {
        Swal.fire({
            title: 'Hapus Produk?',
            html: `Yakin ingin menghapus <b class="text-rose-600">${name}</b> dari sistem?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#0f172a',
            cancelButtonColor: '#f1f5f9',
            confirmButtonText: '<span class="px-4">Ya, Hapus</span>',
            cancelButtonText: '<span class="text-slate-600">Batal</span>',
            customClass: { popup: 'rounded-3xl', confirmButton: 'rounded-xl', cancelButton: 'rounded-xl' }
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('delete-form-' + id).submit();
            }
        });
    }
</script>
@endsection
