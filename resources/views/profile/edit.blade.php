@extends('layouts.app', ['activePage' => 'profile'])

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="container mx-auto px-4 max-w-3xl">

        <h1 class="text-2xl font-bold text-slate-800 mb-6">Pengaturan Akun</h1>

        {{-- Form Edit Profil --}}
        <div class="bg-white rounded-2xl shadow-sm border border-orange-100 overflow-hidden mb-6">
            <div class="px-6 py-4 border-b border-orange-50 bg-orange-50/30">
                <h2 class="text-sm font-bold text-orange-600 uppercase tracking-wider">Informasi Profil</h2>
            </div>
            <form action="{{ route('profile.update') }}" method="POST" class="p-6">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    {{-- Nama --}}
                    <div class="space-y-1">
                        <label class="block text-xs font-bold text-slate-500 uppercase">Nama Lengkap</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}"
                            class="w-full border-gray-200 rounded-xl focus:ring-orange-500 focus:border-orange-500 text-sm">
                        @error('name') <span class="text-red-500 text-[10px]">{{ $message }}</span> @enderror
                    </div>

                    {{-- Email --}}
                    <div class="space-y-1">
                        <label class="block text-xs font-bold text-slate-500 uppercase">Email</label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}"
                            class="w-full border-gray-200 rounded-xl focus:ring-orange-500 focus:border-orange-500 text-sm">
                        @error('email') <span class="text-red-500 text-[10px]">{{ $message }}</span> @enderror
                    </div>

                    {{-- NIK --}}
                    <div class="space-y-1">
                        <label class="block text-xs font-bold text-slate-500 uppercase">NIK (16 Digit)</label>
                        <input type="text" name="nik" value="{{ old('nik', $user->nik) }}" maxlength="16"
                            class="w-full border-gray-200 rounded-xl focus:ring-orange-500 focus:border-orange-500 text-sm">
                        @error('nik') <span class="text-red-500 text-[10px]">{{ $message }}</span> @enderror
                    </div>

                    {{-- No HP --}}
                    <div class="space-y-1">
                        <label class="block text-xs font-bold text-slate-500 uppercase">No. Handphone</label>
                        <input type="text" name="no_hp" value="{{ old('no_hp', $user->no_hp) }}"
                            class="w-full border-gray-200 rounded-xl focus:ring-orange-500 focus:border-orange-500 text-sm">
                        @error('no_hp') <span class="text-red-500 text-[10px]">{{ $message }}</span> @enderror
                    </div>

                    {{-- No Loket --}}
                    <div class="space-y-1 md:col-span-2">
                        <label class="block text-xs font-bold text-slate-500 uppercase">No. Loket</label>
                        <input type="text" name="no_loket" value="{{ old('no_loket', $user->no_loket) }}"
                            class="w-full border-gray-200 rounded-xl focus:ring-orange-500 focus:border-orange-500 text-sm">
                        @error('no_loket') <span class="text-red-500 text-[10px]">{{ $message }}</span> @enderror
                    </div>
                </div>

                <button type="submit" class="mt-6 bg-orange-500 hover:bg-orange-600 text-white px-6 py-2.5 rounded-xl text-sm font-bold transition shadow-lg shadow-orange-100">
                    Simpan Perubahan
                </button>
            </form>
        </div>

        {{-- Form Ubah Password --}}
        <div class="bg-white rounded-2xl shadow-sm border border-orange-100 overflow-hidden">
            <div class="px-6 py-4 border-b border-orange-50 bg-orange-50/30">
                <h2 class="text-sm font-bold text-orange-600 uppercase tracking-wider">Ubah Password Keamanan</h2>
            </div>

            <form action="{{ route('profile.password') }}" method="POST" class="p-6 space-y-4">
                @csrf
                @method('PUT')

                {{-- Password Saat Ini --}}
                <div class="space-y-1">
                    <label class="block text-xs font-bold text-slate-500 uppercase">Password Saat Ini</label>
                    <div class="relative flex items-center" x-data="{ show: false }">
                        <input :type="show ? 'text' : 'password'" name="current_password"
                            class="w-full border-gray-200 rounded-xl focus:ring-orange-500 focus:border-orange-500 text-sm pr-12 py-2.5">
                        <button type="button" @click="show = !show"
                            class="absolute right-0 h-full px-4 flex items-center text-gray-400 hover:text-orange-500 transition focus:outline-none">
                            <i class="fas" :class="show ? 'fa-eye-slash' : 'fa-eye'"></i>
                        </button>
                    </div>
                    @error('current_password') <span class="text-red-500 text-[10px]">{{ $message }}</span> @enderror
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    {{-- Password Baru --}}
                    <div class="space-y-1">
                        <label class="block text-xs font-bold text-slate-500 uppercase">Password Baru</label>
                        <div class="relative flex items-center" x-data="{ show: false }">
                            <input :type="show ? 'text' : 'password'" name="password"
                                class="w-full border-gray-200 rounded-xl focus:ring-orange-500 focus:border-orange-500 text-sm pr-12 py-2.5">
                            <button type="button" @click="show = !show"
                                class="absolute right-0 h-full px-4 flex items-center text-gray-400 hover:text-orange-500 transition focus:outline-none">
                                <i class="fas" :class="show ? 'fa-eye-slash' : 'fa-eye'"></i>
                            </button>
                        </div>
                        @error('password') <span class="text-red-500 text-[10px]">{{ $message }}</span> @enderror
                    </div>

                    {{-- Konfirmasi Password --}}
                    <div class="space-y-1">
                        <label class="block text-xs font-bold text-slate-500 uppercase">Konfirmasi Password</label>
                        <div class="relative flex items-center" x-data="{ show: false }">
                            <input :type="show ? 'text' : 'password'" name="password_confirmation"
                                class="w-full border-gray-200 rounded-xl focus:ring-orange-500 focus:border-orange-500 text-sm pr-12 py-2.5">
                            <button type="button" @click="show = !show"
                                class="absolute right-0 h-full px-4 flex items-center text-gray-400 hover:text-orange-500 transition focus:outline-none">
                                <i class="fas" :class="show ? 'fa-eye-slash' : 'fa-eye'"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <button type="submit" class="bg-slate-800 hover:bg-slate-900 text-white px-6 py-2.5 rounded-xl text-sm font-bold transition shadow-lg">
                    Update Password
                </button>
            </form>
        </div>

    </div>
</div>

{{-- SweetAlert2 & Scripts --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: "{{ session('success') }}",
            showConfirmButton: false,
            timer: 3000,
            background: '#ffffff',
            iconColor: '#f97316',
            customClass: {
                popup: 'rounded-2xl shadow-xl'
            }
        });
    @endif

    @if($errors->any())
        Swal.fire({
            icon: 'error',
            title: 'Oops...',
            text: 'Ada beberapa kesalahan pada inputan Anda.',
            confirmButtonColor: '#f97316',
            customClass: {
                popup: 'rounded-2xl shadow-xl'
            }
        });
    @endif
</script>
@endsection
