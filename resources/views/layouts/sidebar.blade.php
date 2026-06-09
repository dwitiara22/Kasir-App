    {{-- SIDEBAR --}}
    <aside
        :class="{
            'w-64': sidebarOpen,
            'w-16': !sidebarOpen,
            'left-0': sidebarOpen,
            '-left-full lg:left-0': !sidebarOpen
        }"
        class="fixed top-0 h-screen bg-slate-900 text-slate-300 border-r border-slate-800 shadow-2xl z-50 transition-all duration-300 ease-in-out flex flex-col"
    >
        {{-- LOGO SECTION --}}
        <div class="h-16 flex items-center border-b border-slate-800 shrink-0 overflow-hidden"
            :class="sidebarOpen ? 'px-4' : 'justify-center'">
            <div class="flex items-center min-w-max">
                {{-- Tambahkan w-8 atau h-8 agar ukurannya konsisten saat sidebar mengecil --}}
                <img src="{{ asset('image/logo.png') }}" class="h-8 w-8 object-contain">

                <span x-show="sidebarOpen"
                    x-transition:enter="transition ease-out duration-300"
                    x-transition:enter-start="opacity-0"
                    x-transition:enter-end="opacity-100"
                    class="ml-3 font-bold text-lg text-white whitespace-nowrap">
                    KOPERASI SUPM
                </span>
            </div>
        </div>

        {{-- NAVIGATION --}}
        <nav class="flex-1 overflow-y-auto py-4 no-scrollbar">
            <ul class="space-y-1 px-3">

                {{-- DASHBOARD --}}
                <li x-data="{ hover: false }" class="relative">
                    <a href="{{ route('dashboard') }}" @mouseenter="hover = true" @mouseleave="hover = false"
                        class="flex items-center py-2.5 px-3 rounded-lg transition-all duration-200
                        {{ $activePage == 'dashboard' ? 'bg-orange-600 text-white shadow-lg shadow-orange-600/20' : 'hover:bg-slate-800 hover:text-white' }}"
                        :class="!sidebarOpen ? 'justify-center' : ''">
                        <i class="fas fa-th-large w-8 text-lg text-center"></i>
                        <span x-show="sidebarOpen" class="ml-1 font-medium">Dashboard</span>
                    </a>
                    {{-- Tooltip saat sidebar ciut --}}
                    <template x-if="!sidebarOpen">
                        <div x-show="hover" class="fixed left-14 px-3 py-1.5 bg-orange-600 text-white text-xs rounded shadow-xl z-50 whitespace-nowrap">Dashboard</div>
                    </template>
                </li>

                {{-- SECTION: OPERASIONAL --}}
                <div class="text-[10px] text-slate-500 uppercase px-4 py-2 mt-6 font-bold tracking-widest" x-show="sidebarOpen">Operasional Penjualan</div>
                @if(auth()->user()->role == 1)
                {{-- KASIR (POS) - Ini halaman transaksi --}}
                <li x-data="{ hover: false }" class="relative">
                    <a href="{{ route('master.kasir.index') }}" @mouseenter="hover = true" @mouseleave="hover = false"
                        class="flex items-center py-2.5 px-3 rounded-lg transition-all duration-200
                        {{ $activePage == 'kasir' ? 'bg-orange-600 text-white shadow-lg' : 'hover:bg-slate-800 hover:text-white' }}"
                        :class="!sidebarOpen ? 'justify-center' : ''">
                        <i class="fas fa-shopping-cart w-8 text-lg text-center"></i>
                        <span x-show="sidebarOpen" class="ml-1 font-medium">Kasir (POS)</span>
                    </a>
                    <template x-if="!sidebarOpen">
                        <div x-show="hover" class="fixed left-14 px-3 py-1.5 bg-orange-600 text-white text-xs rounded shadow-xl z-50 whitespace-nowrap">Transaksi POS</div>
                    </template>
                </li>
                @endif

                {{-- MENU TRANSAKSI BARU --}}
                <li x-data="{ hover: false }" class="relative">
                    <a href="{{ route('master.transaksi.index') }}" @mouseenter="hover = true" @mouseleave="hover = false"
                        class="flex items-center py-2.5 px-3 rounded-lg transition-all duration-200
                        {{ ($activePage == 'transaksi.penjualan' || $activePage == 'master.transaksi') ? 'bg-orange-600 text-white shadow-lg' : 'hover:bg-slate-800 hover:text-white' }}"
                        :class="!sidebarOpen ? 'justify-center' : ''">
                        <i class="fas fa-plus-circle w-8 text-lg text-center"></i>
                        <span x-show="sidebarOpen" class="ml-1 font-medium">Transaksi Baru</span>
                    </a>
                    {{-- Tooltip saat sidebar tertutup --}}
                    <template x-if="!sidebarOpen">
                        <div x-show="hover" class="fixed left-14 px-3 py-1.5 bg-orange-600 text-white text-xs rounded shadow-xl z-50 whitespace-nowrap">
                            Transaksi Baru
                        </div>
                    </template>
                </li>

                {{-- MENU RIWAYAT PENJUALAN --}}
                <li x-data="{ hover: false }" class="relative">
                    <a href="{{ route('master.transaksi.riwayat') }}" @mouseenter="hover = true" @mouseleave="hover = false"
                        class="flex items-center py-2.5 px-3 rounded-lg transition-all duration-200
                        {{ $activePage == 'transaksi.riwayat' ? 'bg-orange-600 text-white shadow-lg' : 'hover:bg-slate-800 hover:text-white' }}"
                        :class="!sidebarOpen ? 'justify-center' : ''">
                        <i class="fas fa-history w-8 text-lg text-center"></i>
                        <span x-show="sidebarOpen" class="ml-1 font-medium">Riwayat Penjualan</span>
                    </a>
                    <template x-if="!sidebarOpen">
                        <div x-show="hover" class="fixed left-14 px-3 py-1.5 bg-orange-600 text-white text-xs rounded shadow-xl z-50 whitespace-nowrap">
                            Riwayat Penjualan
                        </div>
                    </template>
                </li>

                {{-- MENU LAPORAN KASBON --}}
                <li x-data="{ hover: false }" class="relative">
                    <a href="{{ route('master.kasbon.index') }}" @mouseenter="hover = true" @mouseleave="hover = false"
                        class="flex items-center py-2.5 px-3 rounded-lg transition-all duration-200
                        {{ $activePage == 'transaksi.kasbon' ? 'bg-orange-600 text-white shadow-lg' : 'hover:bg-slate-800 hover:text-white' }}"
                        :class="!sidebarOpen ? 'justify-center' : ''">
                        <i class="fas fa-file-invoice-dollar w-8 text-lg text-center"></i>
                        <span x-show="sidebarOpen" class="ml-1 font-medium">Laporan Kasbon</span>
                    </a>
                    <template x-if="!sidebarOpen">
                        <div x-show="hover" class="fixed left-14 px-3 py-1.5 bg-orange-600 text-white text-xs rounded shadow-xl z-50 whitespace-nowrap">
                            Laporan Kasbon
                        </div>
                    </template>
                </li>
                {{-- SECTION: DATA MASTER --}}
                <div class="text-[10px] text-slate-500 uppercase px-4 py-2 mt-6 font-bold tracking-widest" x-show="sidebarOpen">Data Utama</div>

                {{-- ANGGOTA (Bisa diakses semua role sesuai request) --}}
                <li x-data="{ hover: false }" class="relative">
                    <a href="{{ route('master.anggota.index') }}" @mouseenter="hover = true" @mouseleave="hover = false"
                        class="flex items-center py-2.5 px-3 rounded-lg transition-all duration-200
                        {{ $activePage == 'master.anggota' ? 'bg-orange-600 text-white shadow-lg' : 'hover:bg-slate-800 hover:text-white' }}"
                        :class="!sidebarOpen ? 'justify-center' : ''">
                        <i class="fas fa-users w-8 text-lg text-center"></i>
                        <span x-show="sidebarOpen" class="ml-1 font-medium">Data Anggota</span>
                    </a>
                </li>

                {{-- INVENTARIS / PRODUK --}}
                <li x-data="{ open: {{ str_contains($activePage, 'master.produk') || str_contains($activePage, 'master.kategori') ? 'true' : 'false' }}, hover: false }" class="relative">
                    <button @click="open = !open" @mouseenter="hover = true" @mouseleave="hover = false"
                        class="w-full flex items-center justify-between py-2.5 px-3 rounded-lg transition-all duration-200
                        {{ str_contains($activePage, 'master.produk') || str_contains($activePage, 'master.kategori') ? 'bg-slate-800 text-orange-500' : 'hover:bg-slate-800 hover:text-white' }}"
                        :class="!sidebarOpen ? 'justify-center' : ''">
                        <div class="flex items-center">
                            <i class="fas fa-box-open w-8 text-lg text-center"></i>
                            <span x-show="sidebarOpen" class="ml-1 font-medium">Inventaris Toko</span>
                        </div>
                        <i x-show="sidebarOpen" class="fas fa-chevron-down text-[10px] transition-transform duration-300" :class="open ? 'rotate-180' : ''"></i>
                    </button>
                    <div x-show="open && sidebarOpen" x-collapse class="pl-9 mt-1 space-y-1 text-sm">
                        <a href="{{ route('master.produk.index') }}" class="block py-2 {{ $activePage == 'master.produk' ? 'text-orange-500 font-bold' : 'text-slate-400 hover:text-white' }}">Data Barang</a>
                        <a href="{{ route('master.kategori.index') }}" class="block py-2 {{ $activePage == 'master.kategori' ? 'text-orange-500 font-bold' : 'text-slate-400 hover:text-white' }}">Kategori Produk</a>
                    </div>
                </li>

                {{-- SECTION: KHUSUS MANAGER (Role 1) --}}
                @if(auth()->user()->role == 1)
                <div class="text-[10px] text-slate-500 uppercase px-4 py-2 mt-6 font-bold tracking-widest" x-show="sidebarOpen">Pengaturan Sistem</div>

                {{-- MANAJEMEN USER (TEMPAT MENAMBAH KASIR) --}}
                <li x-data="{ hover: false }" class="relative">
                    <a href="{{ route('master.user.index') }}" @mouseenter="hover = true" @mouseleave="hover = false"
                        class="flex items-center py-2.5 px-3 rounded-lg transition-all duration-200
                        {{ $activePage == 'master.manager' ? 'bg-orange-600 text-white shadow-lg' : 'hover:bg-slate-800 hover:text-white' }}"
                        :class="!sidebarOpen ? 'justify-center' : ''">
                        <i class="fas fa-user-shield w-8 text-lg text-center"></i>
                        <span x-show="sidebarOpen" class="ml-1 font-medium">Manajemen User</span>
                    </a>
                    <template x-if="!sidebarOpen">
                        <div x-show="hover" class="fixed left-14 px-3 py-1.5 bg-orange-600 text-white text-xs rounded shadow-xl z-50 whitespace-nowrap">Tambah Kasir/Manager</div>
                    </template>
                </li>
                @endif
                {{-- LAPORAN --}}
                <li x-data="{ hover: false }" class="relative">
                    <a href="{{ route('laporan.rekap') }}" @mouseenter="hover = true" @mouseleave="hover = false"
                        class="flex items-center py-2.5 px-3 rounded-lg transition-all duration-200
                        {{ $activePage == 'laporan' ? 'bg-orange-600 text-white' : 'hover:bg-slate-800 hover:text-white' }}"
                        :class="!sidebarOpen ? 'justify-center' : ''">
                        <i class="fas fa-file-invoice w-8 text-lg text-center"></i>
                        <span x-show="sidebarOpen" class="ml-1 font-medium">Laporan Rekap</span>
                    </a>
                </li>


            </ul>
        </nav>

        {{-- FOOTER: AKUN --}}
        <div class="p-4 border-t border-slate-800 bg-slate-900/50">
            <div class="flex items-center overflow-hidden">
                <div class="h-9 w-9 rounded-full bg-gradient-to-tr from-orange-600 to-orange-400 flex items-center justify-center text-white font-bold shrink-0 shadow-inner">
                    {{ substr(auth()->user()->name, 0, 1) }}
                </div>
                <div class="ml-3 leading-tight overflow-hidden" x-show="sidebarOpen">
                    <p class="text-sm font-bold text-white truncate">{{ auth()->user()->name }}</p>
                    <div class="flex items-center">
                        <span class="inline-block w-2 h-2 rounded-full bg-green-500 mr-1.5"></span>
                        <p class="text-[10px] text-slate-500 uppercase tracking-tighter">
                            {{ auth()->user()->role == 1 ? 'Manager' : 'Petugas Kasir' }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </aside>

    <style>
        /* Sembunyikan scrollbar tapi tetap bisa scroll */
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
