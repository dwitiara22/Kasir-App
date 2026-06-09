@extends('layouts.app', ['activePage' => 'transaksi.penjualan'])

@section('content')
<div class="p-4 md:p-6 min-h-screen bg-slate-100 pb-24 md:pb-6" x-data="posSystem()">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- KOLOM KIRI: SCAN & KERANJANG --}}
        <div class="lg:col-span-2 space-y-4">

            {{-- Input Scan & Search Manual --}}
            <div class="bg-white p-4 rounded-2xl shadow-sm border border-slate-200 relative">
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-400">
                        <i class="fas fa-search text-lg"></i>
                    </span>
                    <input type="text"
                        x-model="searchQuery"
                        @input.debounce.300ms="searchManual()"
                        @keydown.enter.prevent="fetchProduk(searchQuery)"
                        class="w-full pl-10 pr-4 py-3 bg-slate-50 border-2 border-blue-100 rounded-xl focus:border-blue-500 focus:ring-0 outline-none text-sm"
                        placeholder="Scan Barcode atau Ketik Nama Produk...">
                </div>

                {{-- Hasil Pencarian Manual (Dropdown) --}}
                <div x-show="searchResults.length > 0"
                     class="absolute z-50 left-0 right-0 mt-2 mx-4 bg-white border border-slate-200 shadow-xl rounded-xl overflow-hidden"
                     @click.away="searchResults = []" x-cloak>
                    <template x-for="p in searchResults" :key="p.id">
                        <div @click="p.stok > 0 ? (addToCart(p), searchResults = [], searchQuery = '') : toast('Stok Habis!', 'error')"
                             class="p-3 flex justify-between items-center border-b border-slate-50 transition-colors"
                             :class="p.stok > 0 ? 'hover:bg-blue-50 cursor-pointer' : 'bg-red-50 opacity-60 cursor-not-allowed'">
                            <div>
                                <div class="font-bold text-slate-800" x-text="p.nama_produk"></div>
                                <div class="text-xs font-medium" :class="p.stok > 0 ? 'text-slate-500' : 'text-red-500'"
                                     x-text="p.stok > 0 ? 'Stok: ' + p.stok + ' | Barcode: ' + (p.barcode || '-') : 'STOK HABIS'"></div>
                            </div>
                            <div class="font-bold text-blue-600" x-text="'Rp ' + formatNumber(p.harga_jual)"></div>
                        </div>
                    </template>
                </div>
            </div>

            {{-- Tabel Keranjang --}}
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="p-4 border-b border-slate-100 flex justify-between items-center bg-white sticky top-0 z-10">
                    <h3 class="font-bold text-slate-700">Daftar Belanja</h3>
                    <div class="flex gap-2">
                        <button @click="confirmClearCart()" x-show="cart.length > 0" class="text-xs text-red-500 font-bold hover:underline">Hapus Semua</button>
                        <span class="text-xs bg-blue-100 text-blue-600 px-2 py-1 rounded-lg font-bold" x-text="cart.length + ' Items'"></span>
                    </div>
                </div>

                <div class="divide-y divide-slate-50 max-h-[60vh] overflow-y-auto">
                    <template x-for="(item, index) in cart" :key="index">
                        <div class="p-4 flex items-center justify-between hover:bg-slate-50 transition-colors">
                            <div class="flex-1">
                                <h4 class="font-bold text-slate-800 text-sm" x-text="item.nama"></h4>
                                <p class="text-xs text-slate-400" x-text="'Rp ' + formatNumber(item.harga)"></p>
                            </div>
                            <div class="flex items-center gap-3">
                                <div class="flex items-center bg-slate-100 rounded-lg p-1 border border-slate-200">
                                    <button @click="updateQty(index, -1)" class="w-8 h-8 bg-white rounded-md shadow-sm text-blue-600 font-black hover:bg-blue-50">-</button>
                                    <span class="px-4 font-bold text-sm text-slate-700" x-text="item.qty"></span>
                                    <button @click="updateQty(index, 1)" class="w-8 h-8 bg-white rounded-md shadow-sm text-blue-600 font-black hover:bg-blue-50">+</button>
                                </div>
                                <p class="font-bold text-blue-600 text-sm w-24 text-right" x-text="'Rp ' + formatNumber(item.harga * item.qty)"></p>
                                <button @click="removeItem(index)" class="text-slate-300 hover:text-red-500 transition-colors ml-2">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                    </template>
                    <template x-if="cart.length === 0">
                        <div class="p-20 text-center flex flex-col items-center">
                            <i class="fas fa-shopping-basket text-4xl text-slate-200 mb-3"></i>
                            <p class="text-slate-400 italic">Keranjang masih kosong</p>
                        </div>
                    </template>
                </div>
            </div>
        </div>

        {{-- KOLOM KANAN: PEMBAYARAN --}}
        <div class="space-y-4">
            <div class="bg-white p-6 rounded-2xl shadow-xl border border-slate-200 sticky top-6">
                <form @submit.prevent="submitForm">
                    <div class="space-y-6">
                        {{-- Dropdown Anggota --}}
                        <div>
                            <label class="text-xs font-black text-slate-500 mb-2 block uppercase tracking-wider">Anggota</label>
                            {{-- UPDATE: Menambahkan event change untuk cek saldo kasbon --}}
                            <select x-model="anggotaId" @change="cekSaldoKasbon()" class="w-full p-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                                <option value="">Pelanggan Umum</option>
                                @foreach($anggotas as $anggota)
                                    <option value="{{ $anggota->id }}">{{ $anggota->nama }}</option>
                                @endforeach
                            </select>

                            {{-- UPDATE: Info Sisa Limit --}}
                            <template x-if="anggotaId && infoKasbon">
                                <div class="mt-2 p-2 rounded-lg text-[10px] font-bold" :class="infoKasbon.sisa_limit <= 0 ? 'bg-red-100 text-red-600' : 'bg-green-100 text-green-600'">
                                    Total Hutang: Rp <span x-text="formatNumber(infoKasbon.total_hutang)"></span> |
                                    Sisa Limit: Rp <span x-text="formatNumber(infoKasbon.sisa_limit)"></span>
                                </div>
                            </template>
                        </div>

                        {{-- Metode Pembayaran --}}
                        <div>
                            <label class="text-xs font-black text-slate-500 mb-2 block uppercase tracking-wider">Metode Pembayaran</label>
                            <div class="grid grid-cols-2 gap-2">
                                <template x-for="m in ['cash', 'kasbon', 'transfer', 'qris']">
                                    <label class="cursor-pointer">
                                        <input type="radio" name="metode_pembayaran" :value="m" x-model="metode" class="hidden peer">
                                        <div class="p-2 text-center rounded-xl border-2 border-slate-100 peer-checked:border-blue-600 peer-checked:bg-blue-50 transition-all">
                                            <span class="text-[10px] font-black uppercase" x-text="m"></span>
                                        </div>
                                    </label>
                                </template>
                            </div>
                            <p x-show="metode === 'kasbon' && !anggotaId" class="text-[10px] text-red-500 mt-1 font-bold italic">* Kasbon wajib memilih Anggota</p>

                            {{-- UPDATE: Alert jika limit tidak cukup --}}
                            <p x-show="metode === 'kasbon' && infoKasbon && (totalPrice() > infoKasbon.sisa_limit)" class="text-[10px] text-red-600 mt-1 font-black animate-pulse">
                                * LIMIT KASBON TIDAK CUKUP! (Maks 5 Juta)
                            </p>
                        </div>

                        {{-- TOTAL HARGA --}}
                        <div class="py-4 border-y-2 border-dashed border-slate-100">
                            <span class="text-xs font-bold text-slate-400 uppercase tracking-widest">Total Tagihan</span>
                            <div class="flex justify-between items-center mt-1">
                                <span class="text-4xl font-black text-blue-600">
                                    <span class="text-xl mr-1">Rp</span><span x-text="formatNumber(totalPrice())"></span>
                                </span>
                            </div>
                        </div>

                        {{-- Input Uang Bayar --}}
                        <div x-show="metode === 'cash'">
                            <label class="text-xs font-black text-slate-500 mb-2 block uppercase tracking-wider">Uang Bayar</label>
                            <div class="relative">
                                <span class="absolute left-4 top-1/2 -translate-y-1/2 font-bold text-blue-400 text-lg">Rp</span>
                                <input type="number" x-model="bayar"
                                    class="w-full pl-12 p-4 bg-blue-50 border-2 border-blue-200 rounded-2xl text-3xl font-black text-blue-700 outline-none focus:border-blue-500">
                            </div>
                        </div>

                        {{-- Info Kembalian --}}
                        <div x-show="metode === 'cash'" class="bg-slate-50 p-4 rounded-xl border border-slate-100 flex justify-between items-center">
                            <span class="text-sm font-bold text-slate-500">Kembalian:</span>
                            <span class="text-xl font-black"
                                  :class="bayar - totalPrice() < 0 ? 'text-red-500' : 'text-green-600'"
                                  x-text="'Rp ' + formatNumber(bayar - totalPrice())"></span>
                        </div>

                        {{-- Tombol Submit --}}
                        <button type="submit"
                            {{-- UPDATE: Menambahkan validasi limit pada tombol disable --}}
                            :disabled="cart.length === 0 || (metode === 'cash' && bayar < totalPrice()) || (metode === 'kasbon' && !anggotaId) || (metode === 'kasbon' && infoKasbon && totalPrice() > infoKasbon.sisa_limit)"
                            class="w-full bg-blue-600 hover:bg-blue-700 disabled:bg-slate-300 text-white py-5 rounded-2xl font-black shadow-lg shadow-blue-200 transition-all text-xl uppercase tracking-widest">
                            Proses Transaksi
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
function posSystem() {
    return {
        searchQuery: '',
        searchResults: [],
        cart: [],
        bayar: 0,
        metode: 'cash',
        anggotaId: '',
        infoKasbon: null, // UPDATE: Menyimpan info limit anggota

        // UPDATE: Fungsi cek limit kasbon ke server
        cekSaldoKasbon() {
            if (!this.anggotaId) {
                this.infoKasbon = null;
                return;
            }
            fetch(`/master/transaksi/cek-limit/${this.anggotaId}`)
                .then(res => res.json())
                .then(data => {
                    this.infoKasbon = data;
                });
        },

        fetchProduk(barcode) {
            if(!barcode) return;
            fetch(`/master/transaksi/get-produk/${barcode}`)
                .then(res => {
                    if(!res.ok) throw new Error('Produk tidak ditemukan');
                    return res.json();
                })
                .then(data => {
                    if (data.stok <= 0) {
                        Swal.fire('Stok Habis', `Produk ${data.nama_produk} tidak tersedia.`, 'error');
                        this.searchQuery = '';
                        return;
                    }
                    this.addToCart(data);
                    this.searchQuery = '';
                    this.toast('Produk ditambahkan');
                })
                .catch(err => {
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        text: 'Barcode ' + barcode + ' tidak terdaftar!',
                        timer: 2000,
                        showConfirmButton: false
                    });
                    this.searchQuery = '';
                });
        },

        searchManual() {
            if (this.searchQuery.length < 2) {
                this.searchResults = [];
                return;
            }
            fetch(`/master/transaksi/search-produk?q=${this.searchQuery}`)
                .then(res => res.json())
                .then(data => {
                    this.searchResults = data;
                });
        },

        addToCart(produk) {
            if (produk.stok <= 0) {
                this.toast('Gagal: Stok Produk Habis', 'error');
                return;
            }

            let existing = this.cart.find(i => i.id === produk.id);
            if (existing) {
                if(existing.qty >= produk.stok) {
                    Swal.fire('Peringatan', 'Stok tidak mencukupi!', 'warning');
                    return;
                }
                existing.qty++;
            } else {
                this.cart.push({
                    id: produk.id,
                    nama: produk.nama_produk,
                    harga: produk.harga_jual,
                    qty: 1,
                    stok_max: produk.stok
                });
            }
        },

        updateQty(index, amount) {
            let item = this.cart[index];
            if (amount > 0 && item.qty >= item.stok_max) {
                this.toast('Maksimal stok tercapai', 'warning');
                return;
            }
            item.qty += amount;
            if (item.qty < 1) this.removeItem(index);
        },

        removeItem(index) {
            this.cart.splice(index, 1);
        },

        confirmClearCart() {
            Swal.fire({
                title: 'Kosongkan?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, Hapus!'
            }).then((result) => {
                if (result.isConfirmed) this.cart = [];
            });
        },

        totalPrice() {
            return this.cart.reduce((sum, item) => sum + (item.harga * item.qty), 0);
        },

        async submitForm() {
            // UPDATE: Validasi tambahan sebelum kirim
            if (this.metode === 'kasbon') {
                if (this.infoKasbon && (this.totalPrice() > this.infoKasbon.sisa_limit)) {
                    Swal.fire('Gagal!', 'Total belanja melebihi limit kasbon anggota (Maks 5 Juta).', 'error');
                    return;
                }
            }

            const result = await Swal.fire({
                title: 'Konfirmasi Transaksi',
                text: "Lanjutkan pembayaran?",
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Ya, Proses!'
            });

            if (!result.isConfirmed) return;

            Swal.fire({ title: 'Memproses...', didOpen: () => { Swal.showLoading() }, allowOutsideClick: false });

            try {
                let response = await fetch("{{ route('master.transaksi.store') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        cart_data: JSON.stringify(this.cart),
                        anggota_id: this.anggotaId,
                        metode_pembayaran: this.metode,
                        bayar: this.bayar
                    })
                });

                let resData = await response.json();

                if (response.ok) {
                    Swal.fire({
                        title: 'Berhasil!',
                        text: "Transaksi Selesai",
                        icon: 'success',
                        showCancelButton: true,
                        confirmButtonText: 'Cetak Struk',
                        cancelButtonText: 'Selesai'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.open(`/master/transaksi/print/${resData.id}`, '_blank');
                        }
                        window.location.reload();
                    });
                } else {
                    throw new Error(resData.message || 'Gagal menyimpan');
                }
            } catch (error) {
                Swal.fire('Gagal!', error.message, 'error');
            }
        },

        formatNumber(n) {
            return new Intl.NumberFormat('id-ID').format(n);
        },

        toast(msg, icon = 'success') {
            const Toast = Swal.mixin({
                toast: true, position: 'top-end', showConfirmButton: false, timer: 1500
            });
            Toast.fire({ icon: icon, title: msg });
        }
    }
}
</script>
@endsection
