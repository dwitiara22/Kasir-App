@extends('layouts.app', ['activePage' => 'master.produk'])

@section('content')
<div class="p-4 md:p-6 min-h-screen bg-slate-50">
    {{-- Breadcrumb & Header --}}
    <div class="mb-6">
        <a href="{{ route('master.produk.index') }}" class="inline-flex items-center text-sm text-slate-500 hover:text-blue-600 transition-colors mb-2">
            <i class="fas fa-arrow-left mr-2"></i> Kembali ke Daftar
        </a>
        <h2 class="text-xl md:text-2xl font-bold text-slate-800 tracking-tight">Tambah Produk Baru</h2>
        <p class="text-sm text-slate-500">Lengkapi data di bawah untuk mencatat aset barang koperasi.</p>
    </div>

    <form action="{{ route('master.produk.store') }}" method="POST" class="max-w-5xl">
        @csrf
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            {{-- Bagian Kiri: Informasi Utama & Harga --}}
            <div class="lg:col-span-2 space-y-6">
                {{-- Card 1: Identitas --}}
                <div class="bg-white p-5 md:p-6 rounded-3xl border border-slate-200 shadow-sm">
                    <h3 class="text-xs font-bold text-blue-600 uppercase tracking-widest mb-4 flex items-center gap-2">
                        <i class="fas fa-info-circle"></i> Informasi Utama
                    </h3>

                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1">Nama Produk <span class="text-red-500">*</span></label>
                            <input type="text" name="nama_produk" value="{{ old('nama_produk') }}" required
                                class="w-full px-4 py-2.5 rounded-xl border @error('nama_produk') border-red-500 @else border-slate-200 @enderror focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 outline-none transition-all"
                                placeholder="Contoh: Aqua Botol 600ml">
                            @error('nama_produk') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-1">Barcode / SKU <span class="text-red-500">*</span></label>
                                <div class="relative">
                                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-400">
                                        <i class="fas fa-barcode text-sm"></i>
                                    </span>
                                    <input type="text" name="barcode" value="{{ old('barcode') }}" required
                                        class="w-full pl-10 pr-4 py-2.5 rounded-xl border @error('barcode') border-red-500 @else border-slate-200 @enderror focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 outline-none transition-all"
                                        placeholder="Scan barcode">
                                </div>
                                @error('barcode') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-1">Kategori</label>
                                <select name="kategori_id"
                                    class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 outline-none transition-all appearance-none bg-white">
                                    <option value="">-- Pilih Kategori --</option>
                                    @foreach($kategoris as $kategori)
                                        <option value="{{ $kategori->id }}" {{ old('kategori_id') == $kategori->id ? 'selected' : '' }}>
                                            {{ $kategori->nama_kategori }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Card 2: Harga --}}
                <div class="bg-white p-5 md:p-6 rounded-3xl border border-slate-200 shadow-sm">
                    <h3 class="text-xs font-bold text-blue-600 uppercase tracking-widest mb-4 flex items-center gap-2">
                        <i class="fas fa-tag"></i> Informasi Harga
                    </h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1">Harga Modal (Beli)</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-400 text-sm font-bold">Rp</span>
                                <input type="number" name="harga_beli" value="{{ old('harga_beli') }}" required
                                    class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-200 focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 outline-none transition-all"
                                    placeholder="0">
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1">Harga Jual</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-emerald-600 text-sm font-bold">Rp</span>
                                <input type="number" name="harga_jual" value="{{ old('harga_jual') }}" required
                                    class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-emerald-500/30 focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 outline-none transition-all font-bold text-emerald-600 text-lg"
                                    placeholder="0">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Bagian Kanan: Satuan & Stok --}}
            <div class="space-y-6">
                <div class="bg-white p-5 md:p-6 rounded-3xl border border-slate-200 shadow-sm">
                    <h3 class="text-xs font-bold text-blue-600 uppercase tracking-widest mb-4 flex items-center gap-2">
                        <i class="fas fa-cubes"></i> Stok & Satuan
                    </h3>

                    <div class="space-y-4">
                        {{-- Satuan Produk dengan Datalist (Saran) --}}
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1">Satuan</label>
                            <input list="satuan_list" name="satuan" value="{{ old('satuan', 'pcs') }}"
                                class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 outline-none transition-all"
                                placeholder="Ketik atau pilih...">
                            <datalist id="satuan_list">
                                <option value="pcs">
                                <option value="box">
                                <option value="kg">
                                <option value="botol">
                                <option value="sachet">
                                <option value="pack">
                                <option value="lusin">
                            </datalist>
                            <p class="text-[10px] text-slate-400 mt-1">Contoh: pcs, box, atau sachet.</p>
                        </div>

                        {{-- Stok Awal --}}
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1">Jumlah Stok Awal</label>
                            <input type="number" name="stok_awal" value="{{ old('stok_awal', 0) }}" required
                                class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 outline-none transition-all text-center text-2xl font-black text-slate-800"
                                placeholder="0">
                            <p class="text-[10px] text-slate-400 mt-2 italic text-center">
                                * Akan dicatat sebagai saldo awal modal.
                            </p>
                        </div>

                        {{-- Stok Minimal --}}
                        <div class="pt-2 border-t border-slate-100">
                            <label class="block text-sm font-semibold text-slate-700 mb-1 text-center">Peringatan Stok Minim</label>
                            <input type="number" name="min_stok" value="{{ old('min_stok', 5) }}"
                                class="w-full px-4 py-2.5 rounded-xl border border-dashed border-red-200 focus:ring-4 focus:ring-red-500/10 focus:border-red-400 outline-none transition-all text-center text-red-500 font-bold"
                                placeholder="5">
                        </div>
                    </div>
                </div>

                {{-- Aksi --}}
                <div class="flex flex-col gap-3">
                    <button type="submit" class="w-full py-4 bg-slate-900 hover:bg-black text-white font-bold rounded-2xl shadow-xl transition-all active:scale-95 flex items-center justify-center gap-2 uppercase tracking-widest text-xs">
                        <i class="fas fa-save"></i>
                        Simpan Produk
                    </button>
                    <a href="{{ route('master.produk.index') }}" class="w-full py-3.5 bg-white border border-slate-200 text-slate-400 font-semibold rounded-2xl text-center hover:bg-slate-50 transition-all text-xs">
                        Kembali
                    </a>
                </div>
            </div>
        </div>
    </form>
</div>

<style>
    /* Hilangkan panah up/down pada input number */
    input::-webkit-outer-spin-button,
    input::-webkit-inner-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }
    input[type=number] {
        -moz-appearance: textfield;
    }
</style>
@endsection
