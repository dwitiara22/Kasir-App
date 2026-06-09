<header
    :class="sidebarOpen
        ? 'lg:ml-64 w-full lg:w-[calc(100%-16rem)]'
        : 'lg:ml-16 w-full lg:w-[calc(100%-4rem)]'"
    class="fixed top-0 left-0 right-0 h-16 bg-orange-600 border-b border-orange-700 shadow-lg z-40 transition-all duration-300"
>
    <div class="flex items-center justify-between h-full px-4">

        {{-- LEFT: HAMBURGER --}}
        <div class="flex items-center gap-4">
            <button
                @click="sidebarOpen = !sidebarOpen"
                class="p-2 rounded-md text-orange-50 hover:bg-orange-700 hover:text-white focus:outline-none focus:ring-2 focus:ring-orange-300 transition"
            >
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>

            {{-- Brand / Nama Aplikasi --}}
            <h1 class="hidden sm:block text-white font-semibold text-lg tracking-wide">
                KOPMART - Koperasi SUPM
            </h1>
        </div>

        {{-- RIGHT AREA --}}
        <div class="flex items-center gap-2 sm:gap-4">

            @auth
                {{-- Notification --}}
                <button class="relative p-2 rounded-md text-orange-100 hover:bg-orange-700 transition">
                    <i class="far fa-bell text-lg"></i>
                    <span class="absolute top-1.5 right-1.5 flex h-2.5 w-2.5">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-red-500 border border-orange-600"></span>
                    </span>
                </button>

                {{-- Avatar & Dropdown --}}
                <div class="relative flex items-center gap-3 border-l border-orange-500 pl-4" x-data="{ open: false }">

                    {{-- Nama & Role --}}
                    <div class="hidden sm:flex flex-col text-right">
                        <span class="text-xs font-semibold text-white leading-tight">
                            {{ auth()->user()->nama }}
                        </span>
                        <span class="text-[10px] text-orange-200 leading-tight">
                            @if(auth()->user()->role == 1)
                                Manager
                            @elseif(auth()->user()->role == 2)
                                Kasir
                            @else
                                Anggota
                            @endif
                        </span>
                    </div>

                    {{-- Tombol Profil --}}
                    <button @click="open = !open" @click.away="open = false" class="focus:outline-none">
                        <div class="h-9 w-9 rounded-full overflow-hidden border-2 border-orange-400 flex items-center justify-center text-white font-semibold text-sm shadow-md cursor-pointer hover:border-white transition">
                            @if(auth()->user()->foto_profil)
                                <img src="{{ asset('storage/' . auth()->user()->foto_profil) }}" class="w-full h-full object-cover">
                            @else
                                <div class="bg-orange-800 w-full h-full flex items-center justify-center">
                                    {{ substr(auth()->user()->nama, 0, 1) }}
                                </div>
                            @endif
                        </div>
                    </button>

                    {{-- Dropdown --}}
                    <div x-show="open"
                        x-cloak
                        x-transition
                        class="absolute right-0 top-12 w-48 bg-white rounded-xl shadow-2xl border border-orange-100 py-2 z-50 text-slate-700">

                        <div class="px-4 py-2 border-b border-orange-50 mb-1">
                            <p class="text-[10px] font-bold text-orange-400 uppercase tracking-wider">
                                Menu Akun
                            </p>
                        </div>

                        <a href="{{ route('profile.edit') }}" class="flex items-center gap-2 px-4 py-2 text-sm hover:bg-orange-50 hover:text-orange-600 transition">
                            <i class="fas fa-user-circle w-4"></i>
                            <span>Profil Saya</span>
                        </a>

                        <a href="{{ route('profile.edit') }}" class="flex items-center gap-2 px-4 py-2 text-sm hover:bg-orange-50 hover:text-orange-600 transition">
                            <i class="fas fa-key w-4"></i>
                            <span>Ubah Password</span>
                        </a>

                        <hr class="my-1 border-orange-50">

                        <form id="logout-form" method="POST" action="{{ route('logout') }}" class="hidden">
                            @csrf
                        </form>

                        <button type="button"
                            onclick="confirmLogout()"
                            class="w-full flex items-center gap-2 px-4 py-2 text-sm text-red-600 hover:bg-red-50 transition">
                            <i class="fas fa-sign-out-alt w-4"></i>
                            <span>Keluar (Logout)</span>
                        </button>
                    </div>
                </div>
            @endauth

            @guest
                <a href=""
                   class="flex items-center gap-2 px-4 py-2 rounded-lg bg-orange-700 border border-orange-400 text-white text-sm font-bold hover:bg-orange-500 transition-all active:scale-95">
                    <i class="fas fa-sign-in-alt"></i>
                    <span>LOGIN</span>
                </a>
            @endguest
        </div>
    </div>
</header>
{{-- Logic SweetAlert untuk Berhasil & Gagal Login --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // 1. Alert Jika Berhasil Login
        @if(session('login_success'))
            Swal.fire({
                icon: 'success',
                title: 'Login Berhasil!',
                text: "{{ session('login_success') }}",
                showConfirmButton: false,
                timer: 2500,
                timerProgressBar: true,
                background: '#ffffff',
                iconColor: '#f97316', // Warna orange sesuai tema Kopmart
                customClass: {
                    title: 'text-slate-800 font-bold',
                    popup: 'rounded-3xl shadow-2xl'
                }
            });
        @endif

        // 2. Alert Jika Gagal Login (Opsional, jika ingin pakai pop-up)
        @if(session('login_error'))
            Swal.fire({
                icon: 'error',
                title: 'Autentikasi Gagal',
                text: "{{ session('login_error') }}",
                confirmButtonText: 'Coba Lagi',
                confirmButtonColor: '#f97316',
                customClass: {
                    popup: 'rounded-3xl shadow-2xl',
                    confirmButton: 'rounded-xl px-10 py-3 font-bold'
                }
            });
        @endif
    });

    // 3. Fungsi Logout dengan Konfirmasi Profesional
    function confirmLogout() {
        Swal.fire({
            title: 'Yakin ingin keluar?',
            text: "Sesi Anda akan diakhiri dan harus login kembali.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444', // Merah untuk logout
            cancelButtonColor: '#94a3b8',
            confirmButtonText: 'Ya, Keluar sekarang',
            cancelButtonText: 'Batal',
            reverseButtons: true,
            customClass: {
                popup: 'rounded-3xl shadow-2xl',
                confirmButton: 'rounded-xl px-6 py-3 font-bold',
                cancelButton: 'rounded-xl px-6 py-3 font-bold'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('logout-form').submit();
            }
        });
    }
</script>
