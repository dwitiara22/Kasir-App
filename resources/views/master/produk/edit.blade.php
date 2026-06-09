@extends('layouts.app', ['activePage' => 'master.produk'])

@section('content')
<div class="p-4 md:p-6 min-h-screen bg-slate-50">
    {{-- Breadcrumb & Header --}}
    <div class="mb-6">
        <a href="{{ route('master.produk.index') }}" class="inline-flex items-center text-sm text-slate-500 hover:text-blue-600 transition-colors mb-2">
            <i class="fas fa-arrow-left mr-2"></i> Kembali ke Daftar
        </a>
        <h2 class="text-xl md:text-2xl font-bold text-slate-800 tracking-tight">Edit Produk</h2>
        <p class="text-sm text-slate-500">Perbarui informasi aset barang koperasi: <span class="text-blue-600 font-bold">{{ $produk->nama_produk }}</span></p>
    </div>

    {{-- Gunakan method PUT untuk update --}}
    <form action="{{ route('master.produk.update', $produk->id) }}" method="POST" class="max-w-5xl">
        @csrf
        @method('PUT')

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
                            <input type="text" name="nama_produk" value="{{ old('nama_produk', $produk->nama_produk) }}" required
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
                                    <input type="text" name="barcode" value="{{ old('barcode', $produk->barcode) }}" required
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
                                        <option value="{{ $kategori->id }}" {{ old('kategori_id', $produk->kategori_id) == $kategori->id ? 'selected' : '' }}>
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
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-xs font-bold text-blue-600 uppercase tracking-widest flex items-center gap-2">
                            <i class="fas fa-tag"></i> Informasi Harga
                        </h3>
                        <span class="text-[10px] bg-emerald-50 text-emerald-600 px-2 py-1 rounded-lg font-bold">
                            Margin: Rp {{ number_format($produk->harga_jual - $produk->harga_beli, 0, ',', '.') }}
                        </span>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1">Harga Modal (Beli)</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-400 text-sm font-bold">Rp</span>
                                <input type="number" name="harga_beli" value="{{ old('harga_beli', $produk->harga_beli) }}" required
                                    class="w-full pl-10 pr-4 py-2.5 rounded-xl border @error('harga_beli') border-red-500 @else border-slate-200 @enderror focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 outline-none transition-all"
                                    placeholder="0">
                            </div>
                            @error('harga_beli') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1">Harga Jual</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-emerald-600 text-sm font-bold">Rp</span>
                                <input type="number" name="harga_jual" value="{{ old('harga_jual', $produk->harga_jual) }}" required
                                    class="w-full pl-10 pr-4 py-2.5 rounded-xl border @error('harga_jual') border-emerald-500 @else border-emerald-500/30 @enderror focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 outline-none transition-all font-bold text-emerald-600 text-lg"
                                    placeholder="0">
                            </div>
                            @error('harga_jual') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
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
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1">Satuan</label>
                            <input list="satuan_list" name="satuan" value="{{ old('satuan', $produk->satuan) }}" required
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
                        </div>

                        {{-- Stok Saat Ini (Read-only agar aman) --}}
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1">Stok Saat Ini</label>
                            <div class="relative">
                                <input type="number" name="stok" value="{{ old('stok', $produk->stok) }}" required
                                    class="w-full px-4 py-3 rounded-xl border border-slate-100 bg-slate-50 text-center text-2xl font-black {{ $produk->stok <= $produk->min_stok ? 'text-red-600' : 'text-slate-800' }} cursor-not-allowed shadow-inner"
                                    readonly>
                                @if($produk->stok <= 0)
                                    <div class="absolute inset-0 flex items-center justify-center">
                                        <span class="bg-red-600 text-white text-[10px] px-2 py-0.5 rounded-md font-bold uppercase rotate-12 shadow-sm">Habis</span>
                                    </div>
                                @endif
                            </div>
                            <p class="text-[10px] text-slate-400 mt-2 italic text-center leading-relaxed">
                                * Stok hanya dapat diupdate otomatis melalui modul <br><b>Transaksi Penjualan</b> atau <b>Stok Masuk</b>.
                            </p>
                        </div>

                        <div class="pt-4 border-t border-slate-100">
                            <label class="block text-sm font-semibold text-slate-700 mb-1 text-center">Ambang Batas Stok Minim</label>
                            <input type="number" name="min_stok" value="{{ old('min_stok', $produk->min_stok) }}" required
                                class="w-full px-4 py-2.5 rounded-xl border border-dashed border-red-200 focus:ring-4 focus:ring-red-500/10 focus:border-red-400 outline-none transition-all text-center text-red-500 font-bold"
                                placeholder="5">
                            <p class="text-[10px] text-slate-400 mt-1 text-center">Muncul peringatan jika stok &le; angka ini.</p>
                        </div>
                    </div>
                </div>

                {{-- Aksi --}}
                <div class="flex flex-col gap-3">
                    <button type="submit" class="w-full py-4 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-2xl shadow-lg shadow-blue-200 transition-all active:scale-95 flex items-center justify-center gap-2 uppercase tracking-widest text-xs">
                        <i class="fas fa-save"></i>
                        Simpan Perubahan
                    </button>
                    <a href="{{ route('master.produk.index') }}" class="w-full py-3.5 bg-white border border-slate-200 text-slate-500 font-semibold rounded-2xl text-center hover:bg-slate-50 transition-all text-xs">
                        Batal
                    </a>
                </div>
            </div>
        </div>
    </form>
</div>

<style>
    /* Menghilangkan panah pada input number */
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
