<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Login | Kopmart</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @vite('resources/css/app.css')
    <link href="../src/style.css" rel="stylesheet">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        [x-cloak] { display: none !important; }
        /* Smooth transition untuk input */
        input { transition: all 0.2s ease-in-out; }
    </style>
</head>
<body class="bg-[#F8FAFC] font-sans antialiased text-slate-900 min-h-screen flex flex-col">

    <div class="flex-grow flex flex-col justify-center px-4 sm:px-6 lg:px-8 py-10">

        <div class="sm:mx-auto sm:w-full sm:max-w-md text-center">
            {{-- Logo Section - Warna diubah ke Orange sesuai Sidebar --}}
            <div class="inline-flex items-center justify-center h-20 w-20 rounded-3xl bg-orange-600 shadow-2xl shadow-orange-200 mb-6 transform rotate-3 active:scale-95 transition-transform">
                <i class="fas fa-shopping-basket text-white text-4xl -rotate-3"></i>
            </div>

            <h2 class="text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">
                Kopmart <span class="text-orange-600">System</span>
            </h2>
            <p class="mt-3 text-sm text-slate-500 font-medium px-4">
                Kelola transaksi koperasi dengan lebih mudah dan cepat.
            </p>
        </div>

        <div class="mt-10 sm:mx-auto sm:w-full sm:max-w-[440px]">
            <div class="bg-white p-8 sm:p-10 shadow-[0_20px_50px_rgba(249,115,22,0.07)] rounded-[2.5rem] border border-slate-100 relative overflow-hidden">

                {{-- Decorative element - Warna diubah ke Orange --}}
                <div class="absolute top-0 right-0 -mr-16 -mt-16 h-32 w-32 bg-orange-50 rounded-full opacity-50"></div>

                {{-- Alert Error Profesional --}}
                @if($errors->any())
                <div x-data="{ show: true }"
                     x-show="show"
                     x-transition:enter="transition ease-out duration-300"
                     x-transition:enter-start="opacity-0 -translate-y-2"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     class="mb-8 p-4 bg-red-50/50 border border-red-100 rounded-2xl flex items-start gap-4">
                    <div class="bg-red-500 p-2 rounded-xl shrink-0 shadow-lg shadow-red-200">
                        <i class="fas fa-circle-exclamation text-white text-xs"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <h4 class="text-sm font-bold text-red-900 leading-none mb-1">Gagal Masuk</h4>
                        <p class="text-[13px] text-red-700 leading-snug font-medium">{{ $errors->first() }}</p>
                    </div>
                    <button @click="show = false" class="text-red-400 hover:text-red-600 transition-colors">
                        <i class="fas fa-times text-xs"></i>
                    </button>
                </div>
                @endif

                <form action="{{ url('/login') }}" method="POST" class="space-y-6 relative">
                    @csrf

                    {{-- Input Email --}}
                    <div>
                        <label for="email" class="block text-[11px] font-bold uppercase tracking-[0.1em] text-slate-400 mb-2 ml-1">
                            Alamat Email
                        </label>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none text-slate-400 group-focus-within:text-orange-600">
                                <i class="far fa-envelope text-lg"></i>
                            </div>
                            <input id="email" name="email" type="email" autocomplete="email" required
                                   value="{{ old('email') }}"
                                   class="block w-full pl-14 pr-5 py-4 bg-slate-50 border border-slate-200 text-slate-900 text-[15px] rounded-2xl focus:ring-0 focus:border-orange-500 focus:bg-white focus:shadow-lg focus:shadow-orange-500/5 outline-none"
                                   placeholder="nama@koperasi.com">
                        </div>
                    </div>

                    {{-- Input Password --}}
                    <div x-data="{ show: false }">
                        <div class="flex items-center justify-between mb-2 ml-1">
                            <label for="password" class="block text-[11px] font-bold uppercase tracking-[0.1em] text-slate-400">
                                Kata Sandi
                            </label>
                        </div>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none text-slate-400 group-focus-within:text-orange-600">
                                <i class="fas fa-fingerprint text-lg"></i>
                            </div>
                            <input :type="show ? 'text' : 'password'" id="password" name="password" required
                                   class="block w-full pl-14 pr-14 py-4 bg-slate-50 border border-slate-200 text-slate-900 text-[15px] rounded-2xl focus:ring-0 focus:border-orange-500 focus:bg-white focus:shadow-lg focus:shadow-orange-500/5 outline-none"
                                   placeholder="••••••••">

                            <button type="button" @click="show = !show"
                                    class="absolute inset-y-0 right-0 pr-5 flex items-center text-slate-400 hover:text-orange-600 transition-colors">
                                <i class="fas" :class="show ? 'fa-eye-slash' : 'fa-eye'"></i>
                            </button>
                        </div>
                    </div>

                    {{-- Remember Me --}}
                    <div class="flex items-center justify-between px-1">
                        <label class="inline-flex items-center group cursor-pointer">
                            <input id="remember_me" name="remember" type="checkbox"
                                   class="w-5 h-5 text-orange-600 border-slate-300 rounded-lg focus:ring-offset-0 focus:ring-0 transition-all cursor-pointer">
                            <span class="ml-3 text-sm font-medium text-slate-500 group-hover:text-slate-700 transition-colors">Ingat saya</span>
                        </label>
                        <a href="#" class="text-sm font-bold text-orange-600 hover:text-orange-700">Lupa sandi?</a>
                    </div>

                    {{-- Submit Button - Warna Orange --}}
                    <div class="pt-2">
                        <button type="submit"
                                class="w-full h-[60px] flex items-center justify-center gap-3 px-4 border border-transparent rounded-2xl shadow-xl shadow-orange-100 text-[15px] font-bold text-white bg-orange-600 hover:bg-orange-700 focus:ring-4 focus:ring-orange-500/20 transition-all active:scale-[0.97]">
                            <span>Masuk ke Dashboard</span>
                            <i class="fas fa-arrow-right text-xs opacity-70"></i>
                        </button>
                    </div>
                </form>

                {{-- Copyright Inner --}}
                <div class="mt-10 pt-8 border-t border-slate-50 text-center">
                    <p class="text-[11px] font-bold uppercase tracking-widest text-slate-400">
                        &copy; 2026 Kopmart System &bull; <span class="text-orange-500">v1.0</span>
                    </p>
                </div>
            </div>

            <p class="mt-8 text-center text-xs text-slate-400">
                Gunakan akun terdaftar. Hubungi <a href="#" class="underline decoration-orange-200 underline-offset-4 text-slate-500 font-bold">IT Support</a> jika kendala.
            </p>
        </div>
    </div>

    {{-- Global Footer - Warna Orange & Slate --}}
    <footer class="bg-white border-t border-slate-200 py-6 px-8 mt-auto">
        <div class="max-w-7xl mx-auto flex flex-col md:flex-row justify-between items-center gap-4">
            <div class="text-sm text-slate-500">
                &copy; {{ date('Y') }} <span class="font-bold text-orange-600">KOPERASI SUPM</span>. All rights reserved.
            </div>
            <div class="flex items-center gap-6">
                <div class="flex items-center gap-2 px-3 py-1 bg-green-50 rounded-full border border-green-100">
                    <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></span>
                    <span class="text-xs font-bold text-green-700 uppercase tracking-wider">Server Online</span>
                </div>
                <div class="text-xs font-bold text-slate-400 bg-slate-50 px-3 py-1 rounded-full border border-slate-100">
                    BUILD v1.0.0
                </div>
            </div>
        </div>
    </footer>

    {{-- Script SweetAlert disesuaikan warna Orange --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            @if(session('login_success'))
                Swal.fire({
                    icon: 'success',
                    title: 'Login Berhasil!',
                    text: "{{ session('login_success') }}",
                    showConfirmButton: false,
                    timer: 2500,
                    timerProgressBar: true,
                    background: '#ffffff',
                    iconColor: '#f97316',
                    customClass: {
                        title: 'text-slate-800 font-bold',
                        popup: 'rounded-3xl shadow-2xl'
                    }
                });
            @endif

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
    </script>
</body>
</html>
