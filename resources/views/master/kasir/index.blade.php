@extends('layouts.app', ['activePage' => 'kasir'])

@section('content')
<div class="p-4 md:p-8 bg-gray-50 min-h-screen text-gray-800 font-sans"
     x-data="{
        openAdd: false,
        openEdit: false,
        currData: {id: '', name: '', nik: '', no_hp: '', email: '', no_loket: ''}
     }">

    {{-- HEADER SECTION --}}
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 md:mb-8 gap-4">
        <div>
            <h1 class="text-xl md:text-2xl font-bold text-gray-900 tracking-tight">Data Petugas Kasir</h1>
            <p class="text-gray-500 mt-1 text-xs md:text-sm">Kelola akun staf kasir unit Koperasi.</p>
        </div>
        <button @click="openAdd = true"
                class="w-full md:w-auto flex items-center justify-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white font-medium px-5 py-3 md:py-2.5 rounded-xl transition-all shadow-lg shadow-indigo-100 active:scale-95 group">
            <i class="fas fa-cash-register text-xs group-hover:rotate-12 transition-transform"></i>
            <span>Tambah Kasir Baru</span>
        </button>
    </div>

    {{-- STATS SUMMARY --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4 md:gap-6 mb-8">
        <div class="bg-white border border-gray-200 p-4 md:p-5 rounded-xl shadow-sm border-l-4 border-l-indigo-500">
            <p class="text-gray-500 text-[10px] md:text-xs uppercase tracking-wider font-semibold">Total Staf Kasir</p>
            <p class="text-xl md:text-2xl font-bold text-gray-900 mt-1">
                {{ $users->count() }}
                <span class="text-xs md:text-sm font-normal text-gray-400">Petugas</span>
            </p>
        </div>
        <div class="bg-white border border-gray-200 p-4 md:p-5 rounded-xl shadow-sm border-l-4 border-l-green-500 hidden sm:block">
            <p class="text-gray-500 text-[10px] md:text-xs uppercase tracking-wider font-semibold">Status Sistem</p>
            <p class="text-md md:text-lg font-medium text-green-600 mt-1 flex items-center gap-2">
                <span class="h-2 w-2 bg-green-500 rounded-full animate-pulse"></span>
                Siap Melayani
            </p>
        </div>
        <div class="bg-white border border-gray-200 p-4 md:p-5 rounded-xl shadow-sm">
            <p class="text-gray-500 text-[10px] md:text-xs uppercase tracking-wider font-semibold">Update Terakhir</p>
            <p class="text-md md:text-lg font-medium text-gray-700 mt-1">
                {{ $users->max('updated_at')?->format('d M Y') ?? '-' }}
            </p>
        </div>
    </div>

    {{-- TABLE SECTION --}}
    <div class="bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden">
        {{-- Desktop View (Tabel) --}}
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-gray-50 text-gray-600 text-xs uppercase tracking-wider border-b border-gray-200">
                        <th class="px-6 py-4 font-bold">Nama Petugas</th>
                        <th class="px-6 py-4 font-bold text-center">Loket</th>
                        <th class="px-6 py-4 font-bold text-center">NIK</th>
                        <th class="px-6 py-4 font-bold">Kontak & Email</th>
                        <th class="px-6 py-4 font-bold text-right">Tindakan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($users as $user)
                    <tr class="hover:bg-gray-50 transition-colors group">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="h-10 w-10 rounded-full bg-indigo-50 flex items-center justify-center text-indigo-600 font-bold border border-indigo-100 uppercase">
                                    {{ substr($user->name, 0, 1) }}
                                </div>
                                <div>
                                    <p class="font-bold text-gray-900">{{ $user->name }}</p>
                                    <p class="text-xs text-gray-400">ID: #KSR-{{ str_pad($user->id, 3, '0', STR_PAD_LEFT) }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <span class="px-3 py-1 rounded-md text-xs font-bold bg-gray-100 text-gray-700 border border-gray-200">
                                {{ $user->no_loket ?? 'N/A' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-center text-gray-600 font-mono text-sm">
                            {{ $user->nik ?? '—' }}
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-600">
                            <div class="flex flex-col gap-1">
                                <span class="flex items-center gap-2"><i class="far fa-envelope text-gray-400 w-4"></i> {{ $user->email }}</span>
                                <span class="flex items-center gap-2"><i class="fas fa-phone text-gray-400 w-4"></i> {{ $user->no_hp ?? '-' }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex justify-end gap-2">
                                <button @click="openEdit = true; currData = {id: '{{ $user->id }}', name: '{{ $user->name }}', nik: '{{ $user->nik }}', no_hp: '{{ $user->no_hp }}', email: '{{ $user->email }}', no_loket: '{{ $user->no_loket }}'}"
                                        class="p-2 text-gray-400 hover:text-indigo-600 hover:bg-indigo-50 rounded-lg transition-all">
                                    <i class="fas fa-edit text-sm"></i>
                                </button>
                                <button onclick="confirmDelete('{{ $user->id }}')"
                                        class="p-2 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-all">
                                    <i class="fas fa-trash-alt text-sm"></i>
                                </button>
                                <form id="delete-form-{{ $user->id }}" action="{{ route('master.kasir.destroy', $user->id) }}" method="POST" class="hidden">
                                    @csrf @method('DELETE')
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="px-6 py-16 text-center text-gray-400">Belum ada kasir terdaftar.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Mobile View (Card Layout) --}}
        <div class="md:hidden divide-y divide-gray-100">
            @forelse($users as $user)
            <div class="p-4 space-y-4">
                <div class="flex justify-between items-start">
                    <div class="flex items-center gap-3">
                        <div class="h-10 w-10 rounded-xl bg-indigo-600 text-white flex items-center justify-center font-bold shadow-md shadow-indigo-100">
                            {{ substr($user->name, 0, 1) }}
                        </div>
                        <div>
                            <p class="font-bold text-gray-900 leading-tight">{{ $user->name }}</p>
                            <p class="text-[10px] text-gray-400 font-mono">ID: #KSR-{{ str_pad($user->id, 3, '0', STR_PAD_LEFT) }}</p>
                        </div>
                    </div>
                    <div class="flex gap-1">
                        <button @click="openEdit = true; currData = {id: '{{ $user->id }}', name: '{{ $user->name }}', nik: '{{ $user->nik }}', no_hp: '{{ $user->no_hp }}', email: '{{ $user->email }}', no_loket: '{{ $user->no_loket }}'}"
                                class="w-8 h-8 flex items-center justify-center text-indigo-600 bg-indigo-50 rounded-lg">
                            <i class="fas fa-edit text-xs"></i>
                        </button>
                        <button onclick="confirmDelete('{{ $user->id }}')"
                                class="w-8 h-8 flex items-center justify-center text-red-600 bg-red-50 rounded-lg">
                            <i class="fas fa-trash-alt text-xs"></i>
                        </button>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3 text-[11px] bg-gray-50 p-3 rounded-xl border border-gray-100">
                    <div>
                        <p class="text-gray-400 font-bold uppercase tracking-tighter">No. Loket</p>
                        <p class="text-gray-700 font-semibold">{{ $user->no_loket ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-gray-400 font-bold uppercase tracking-tighter">NIK</p>
                        <p class="text-gray-700 font-mono">{{ $user->nik ?? '-' }}</p>
                    </div>
                    <div class="col-span-2">
                        <p class="text-gray-400 font-bold uppercase tracking-tighter">Kontak</p>
                        <p class="text-gray-700 break-all">{{ $user->email }}</p>
                        <p class="text-gray-700">{{ $user->no_hp ?? '-' }}</p>
                    </div>
                </div>
            </div>
            @empty
            <div class="p-10 text-center text-gray-400 italic text-sm">Belum ada kasir terdaftar.</div>
            @endforelse
        </div>
    </div>

    {{-- MODAL TAMBAH & EDIT (Optimized for Mobile) --}}
    <template x-if="true">
        <div>
            {{-- Modal Add --}}
            <div x-show="openAdd" x-cloak x-transition.opacity
                 class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm flex items-end md:items-center justify-center z-[100] p-0 md:p-4">
                <div @click.away="openAdd = false"
                     class="bg-white w-full max-w-lg rounded-t-3xl md:rounded-2xl shadow-2xl overflow-hidden transform transition-all max-h-[90vh] overflow-y-auto">
                    <div class="p-5 md:p-6 border-b border-gray-100 flex justify-between items-center sticky top-0 bg-white z-10">
                        <h2 class="text-lg md:text-xl font-bold text-gray-800 flex items-center gap-3">
                            <span class="h-9 w-9 md:h-10 md:w-10 bg-indigo-100 text-indigo-600 rounded-xl flex items-center justify-center">
                                <i class="fas fa-cash-register text-sm"></i>
                            </span>
                            Registrasi Kasir
                        </h2>
                        <button @click="openAdd = false" class="h-8 w-8 flex items-center justify-center bg-gray-100 rounded-full text-gray-400"><i class="fas fa-times"></i></button>
                    </div>

                    <form action="{{ route('master.kasir.store') }}" method="POST" class="p-6 md:p-8 space-y-4 md:space-y-5">
                        @csrf
                        <div>
                            <label class="block text-[10px] font-bold uppercase text-gray-400 mb-1">Nama Lengkap <span class="text-red-500">*</span></label>
                            <input type="text" name="name" required class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-sm focus:border-indigo-500 outline-none">
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-[10px] font-bold uppercase text-gray-400 mb-1">NIK (16 Digit)</label>
                                <input type="number"
                                    name="nik"
                                    x-on:input="if ($el.value.length > 16) $el.value = $el.value.slice(0, 16)"
                                    onkeypress="return event.charCode >= 48 && event.charCode <= 57"
                                    class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-sm focus:border-indigo-500 outline-none font-mono"
                                    placeholder="Masukkan 16 digit NIK">
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold uppercase text-gray-400 mb-1">No. Loket</label>
                                <input type="text" name="no_loket" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-sm focus:border-indigo-500 outline-none">
                            </div>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-[10px] font-bold uppercase text-gray-400 mb-1">WhatsApp</label>
                                <input type="text" name="no_hp" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-sm focus:border-indigo-500 outline-none">
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold uppercase text-gray-400 mb-1">Email <span class="text-red-500">*</span></label>
                                <input type="email" name="email" required class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-sm focus:border-indigo-500 outline-none">
                            </div>
                        </div>
                        <div class="p-3 bg-amber-50 border border-amber-100 rounded-xl flex items-start gap-2">
                            <i class="fas fa-info-circle text-amber-500 text-xs mt-0.5"></i>
                            <p class="text-[10px] text-amber-800 leading-tight">Password default: <span class="font-bold underline">kasir123</span></p>
                        </div>
                        <div class="flex gap-3 pt-4">
                            <button type="button" @click="openAdd = false" class="flex-1 py-3 text-sm font-bold text-gray-400 hover:bg-gray-50 rounded-xl transition-all">Batal</button>
                            <button type="submit" class="flex-[2] bg-indigo-600 text-white py-3 rounded-xl text-sm font-bold shadow-lg shadow-indigo-100 active:scale-95 transition-all">Simpan Akun</button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Modal Edit --}}
            <div x-show="openEdit" x-cloak x-transition.opacity
                 class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm flex items-end md:items-center justify-center z-[100] p-0 md:p-4">
                <div @click.away="openEdit = false"
                     class="bg-white w-full max-w-lg rounded-t-3xl md:rounded-2xl shadow-2xl overflow-hidden transform transition-all max-h-[90vh] overflow-y-auto">
                    <div class="p-5 md:p-6 border-b border-gray-100 flex justify-between items-center sticky top-0 bg-indigo-600 text-white z-10">
                        <h2 class="text-lg font-bold flex items-center gap-3"><i class="fas fa-edit"></i> Edit Data Kasir</h2>
                        <button @click="openEdit = false" class="text-white/60"><i class="fas fa-times"></i></button>
                    </div>

                    <form :action="'{{ url('master/kasir') }}/' + currData.id" method="POST" class="p-6 md:p-8 space-y-4 md:space-y-5">
                        @csrf @method('PUT')
                        <div>
                            <label class="block text-[10px] font-bold uppercase text-gray-400 mb-1">Nama Lengkap</label>
                            <input type="text" name="name" x-model="currData.name" required class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-sm focus:border-indigo-500 outline-none">
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-[10px] font-bold uppercase text-gray-400 mb-1">NIK</label>
                                <input type="number" name="nik" x-model="currData.nik" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-sm focus:border-indigo-500 outline-none font-mono">
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold uppercase text-gray-400 mb-1">No. Loket</label>
                                <input type="text" name="no_loket" x-model="currData.no_loket" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-sm focus:border-indigo-500 outline-none">
                            </div>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-[10px] font-bold uppercase text-gray-400 mb-1">WhatsApp</label>
                                <input type="text" name="no_hp" x-model="currData.no_hp" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-sm focus:border-indigo-500 outline-none">
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold uppercase text-gray-400 mb-1">Email</label>
                                <input type="email" name="email" x-model="currData.email" required class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-sm focus:border-indigo-500 outline-none">
                            </div>
                        </div>
                        <div class="flex gap-3 pt-4">
                            <button type="button" @click="openEdit = false" class="flex-1 py-3 text-sm font-bold text-gray-400">Batal</button>
                            <button type="submit" class="flex-[2] bg-indigo-600 text-white py-3 rounded-xl text-sm font-bold shadow-lg shadow-indigo-100 active:scale-95 transition-all">Update Data</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </template>
</div>

{{-- SCRIPT SWEETALERT --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    @if(session('success'))
        Swal.fire({ icon: 'success', title: 'Berhasil!', text: "{{ session('success') }}", showConfirmButton: false, timer: 2000, background: '#ffffff', customClass: { popup: 'rounded-2xl' } });
    @endif

    @if($errors->any())
        Swal.fire({ icon: 'error', title: 'Gagal Simpan', text: "{{ $errors->first() }}", confirmButtonColor: '#4f46e5', customClass: { popup: 'rounded-2xl' } });
    @endif

    function confirmDelete(id) {
        Swal.fire({
            title: 'Hapus Akses Kasir?',
            text: "Akun ini akan dihapus permanen!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal',
            reverseButtons: true,
            customClass: { popup: 'rounded-2xl' }
        }).then((result) => {
            if (result.isConfirmed) { document.getElementById('delete-form-' + id).submit(); }
        })
    }
</script>
@endsection
