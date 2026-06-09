@extends('layouts.app', ['activePage' => 'master.manager'])

@section('content')
<div class="p-4 md:p-8 bg-gray-50 min-h-screen text-gray-800 font-sans"
     x-data="{ openAdd: false, openEdit: false, currData: {id: '', name: '', nik: '', no_hp: '', email: ''} }">

    {{-- HEADER SECTION --}}
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 md:mb-8 gap-4">
        <div>
            <h1 class="text-xl md:text-2xl font-bold text-gray-900 tracking-tight">Data Manager</h1>
            <p class="text-gray-500 mt-1 text-xs md:text-sm">Kelola akun pimpinan sistem Koperasi SUPM.</p>
        </div>
        <button @click="openAdd = true"
                class="w-full md:w-auto flex items-center justify-center gap-2 bg-red-600 hover:bg-red-700 text-white font-medium px-5 py-3 md:py-2.5 rounded-lg transition-all shadow-lg shadow-red-100 active:scale-95 group">
            <i class="fas fa-user-shield text-xs group-hover:rotate-12 transition-transform"></i>
            <span>Tambah Manager</span>
        </button>
    </div>

    {{-- STATS SUMMARY --}}
    <div class="grid grid-cols-2 md:grid-cols-2 gap-4 md:gap-6 mb-8">
        <div class="bg-white border border-gray-200 p-4 md:p-5 rounded-xl shadow-sm border-l-4 border-l-red-500">
            <p class="text-gray-400 text-[10px] md:text-xs uppercase tracking-wider font-semibold">Total Manager</p>
            <p class="text-xl md:text-2xl font-bold text-gray-900 mt-1">
                {{ $users->count() }}
                <span class="text-xs md:text-sm font-normal text-gray-400 font-sans">Orang</span>
            </p>
        </div>
        <div class="bg-white border border-gray-200 p-4 md:p-5 rounded-xl shadow-sm">
            <p class="text-gray-400 text-[10px] md:text-xs uppercase tracking-wider font-semibold">Terakhir Update</p>
            <p class="text-sm md:text-lg font-medium text-gray-700 mt-1 truncate">
                {{ $users->max('created_at')?->format('d M Y') ?? '-' }}
            </p>
        </div>
    </div>

    {{-- TABLE & MOBILE CARD SECTION --}}
    <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden">
        {{-- Desktop View Table --}}
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-gray-50 text-gray-600 text-xs uppercase tracking-wider border-b border-gray-200">
                        <th class="px-6 py-4 font-bold">Profil Manager</th>
                        <th class="px-6 py-4 font-bold text-center">NIK</th>
                        <th class="px-6 py-4 font-bold">Kontak</th>
                        <th class="px-6 py-4 font-bold text-center">Akses</th>
                        <th class="px-6 py-4 font-bold text-right">Tindakan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($users as $user)
                    <tr class="hover:bg-gray-50 transition-colors group">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="h-10 w-10 rounded-full bg-red-50 flex items-center justify-center text-red-600 font-bold border border-red-100 uppercase">
                                    {{ substr($user->name, 0, 1) }}
                                </div>
                                <div>
                                    <p class="font-bold text-gray-900 text-sm">{{ $user->name }}</p>
                                    <p class="text-[10px] text-gray-400 uppercase tracking-tighter">ID: #MNGR-{{ str_pad($user->id, 3, '0', STR_PAD_LEFT) }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-center text-gray-600 font-mono text-xs">
                            {{ $user->nik ?? '—' }}
                        </td>
                        <td class="px-6 py-4 text-xs text-gray-600">
                            <div class="flex flex-col gap-1">
                                <span class="flex items-center gap-2"><i class="far fa-envelope text-gray-400 w-3"></i>{{ $user->email }}</span>
                                <span class="flex items-center gap-2"><i class="fas fa-phone text-gray-400 w-3"></i>{{ $user->no_hp ?? '-' }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <span class="px-2 py-1 rounded-full text-[9px] font-black uppercase bg-red-100 text-red-700 border border-red-200">
                                Full Access
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex justify-end gap-1">
                                <button @click="openEdit = true; currData = {id: '{{ $user->id }}', name: '{{ $user->name }}', nik: '{{ $user->nik }}', no_hp: '{{ $user->no_hp }}', email: '{{ $user->email }}'}"
                                        class="p-2 text-gray-400 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-all">
                                    <i class="fas fa-edit text-sm"></i>
                                </button>
                                <button onclick="confirmDelete('{{ $user->id }}')"
                                        class="p-2 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-all">
                                    <i class="fas fa-trash-alt text-sm"></i>
                                </button>
                                <form id="delete-form-{{ $user->id }}" action="{{ route('master.user.destroy', $user->id) }}" method="POST" class="hidden">
                                    @csrf @method('DELETE')
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="px-6 py-12 text-center text-gray-400 italic">Belum ada data manager.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Mobile View Cards --}}
        <div class="md:hidden divide-y divide-gray-100">
            @forelse($users as $user)
            <div class="p-4 active:bg-gray-50 transition-colors">
                <div class="flex justify-between items-start mb-3">
                    <div class="flex items-center gap-3">
                        <div class="h-10 w-10 rounded-xl bg-red-600 text-white flex items-center justify-center font-bold shadow-md shadow-red-100 uppercase">
                            {{ substr($user->name, 0, 1) }}
                        </div>
                        <div>
                            <p class="font-bold text-gray-900 leading-tight">{{ $user->name }}</p>
                            <span class="text-[10px] font-black text-red-600 bg-red-50 px-2 py-0.5 rounded-md uppercase border border-red-100">Full Access</span>
                        </div>
                    </div>
                    <div class="flex gap-2">
                        <button @click="openEdit = true; currData = {id: '{{ $user->id }}', name: '{{ $user->name }}', nik: '{{ $user->nik }}', no_hp: '{{ $user->no_hp }}', email: '{{ $user->email }}'}"
                                class="w-8 h-8 flex items-center justify-center text-blue-600 bg-blue-50 rounded-lg">
                            <i class="fas fa-edit text-xs"></i>
                        </button>
                        <button onclick="confirmDelete('{{ $user->id }}')"
                                class="w-8 h-8 flex items-center justify-center text-red-600 bg-red-50 rounded-lg">
                            <i class="fas fa-trash-alt text-xs"></i>
                        </button>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-y-2 mt-4 text-[11px] bg-gray-50 p-3 rounded-xl border border-gray-100">
                    <div>
                        <p class="text-gray-400 uppercase font-bold tracking-tighter">NIK</p>
                        <p class="text-gray-700 font-mono">{{ $user->nik ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-gray-400 uppercase font-bold tracking-tighter">ID Akun</p>
                        <p class="text-gray-700">#MNGR-{{ str_pad($user->id, 3, '0', STR_PAD_LEFT) }}</p>
                    </div>
                    <div class="col-span-2 mt-1">
                        <p class="text-gray-400 uppercase font-bold tracking-tighter">Kontak</p>
                        <p class="text-gray-700 flex items-center gap-1"><i class="far fa-envelope text-[10px]"></i> {{ $user->email }}</p>
                        <p class="text-gray-700 flex items-center gap-1 mt-0.5"><i class="fas fa-phone text-[10px]"></i> {{ $user->no_hp ?? '-' }}</p>
                    </div>
                </div>
            </div>
            @empty
            <div class="p-10 text-center text-gray-400 italic text-sm">Belum ada data manager.</div>
            @endforelse
        </div>
    </div>

    {{-- MODAL TAMBAH & EDIT (SAMA STRUKTURNYA, DIOPTIMALKAN UNTUK MOBILE) --}}
    <template x-if="true">
        <div>
            {{-- Modal Tambah --}}
            <div x-show="openAdd" x-cloak x-transition.opacity
                 class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm flex items-end md:items-center justify-center z-[100] p-0 md:p-4">
                <div @click.away="openAdd = false"
                     class="bg-white w-full max-w-lg rounded-t-3xl md:rounded-2xl shadow-2xl overflow-hidden transform transition-all max-h-[90vh] overflow-y-auto">
                    <div class="p-5 md:p-6 border-b border-gray-100 flex justify-between items-center sticky top-0 bg-white z-10">
                        <h2 class="text-lg md:text-xl font-bold text-gray-800 flex items-center gap-3">
                            <span class="h-8 w-8 md:h-10 md:w-10 bg-red-100 text-red-600 rounded-lg flex items-center justify-center">
                                <i class="fas fa-user-plus text-xs md:text-sm"></i>
                            </span>
                            Registrasi Manager
                        </h2>
                        <button @click="openAdd = false" class="h-8 w-8 flex items-center justify-center bg-gray-100 rounded-full text-gray-400">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>

                    <form action="{{ route('master.user.store') }}" method="POST" class="p-6 md:p-8 space-y-4">
                        @csrf
                        <input type="hidden" name="role" value="1">
                        <div>
                            <label class="block text-[10px] font-bold uppercase text-gray-400 mb-1">Nama Lengkap</label>
                            <input type="text" name="name" required class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-sm focus:border-red-500 outline-none transition-all">
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-[10px] font-bold uppercase text-gray-400 mb-1">NIK (16 Digit)</label>
                                <input type="number" name="nik" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-sm focus:border-red-500 outline-none transition-all font-mono">
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold uppercase text-gray-400 mb-1">WhatsApp</label>
                                <input type="text" name="no_hp" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-sm focus:border-red-500 outline-none transition-all">
                            </div>
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold uppercase text-gray-400 mb-1">Email Instansi</label>
                            <input type="email" name="email" required class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-sm focus:border-red-500 outline-none transition-all">
                        </div>
                        <div class="p-3 bg-amber-50 border border-amber-100 rounded-xl flex items-start gap-2">
                            <i class="fas fa-info-circle text-amber-500 text-xs mt-0.5"></i>
                            <p class="text-[10px] text-amber-700 leading-tight">Password default sistem: <strong>password123</strong></p>
                        </div>
                        <div class="flex gap-3 pt-4">
                            <button type="button" @click="openAdd = false" class="flex-1 py-3 text-sm font-bold text-gray-400">Batal</button>
                            <button type="submit" class="flex-[2] bg-red-600 text-white py-3 rounded-xl text-sm font-bold shadow-lg shadow-red-100">Simpan Akun</button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Modal Edit (Mirip dengan Tambah, disesuaikan untuk update) --}}
            <div x-show="openEdit" x-cloak x-transition.opacity
                 class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm flex items-end md:items-center justify-center z-[100] p-0 md:p-4">
                <div @click.away="openEdit = false"
                     class="bg-white w-full max-w-lg rounded-t-3xl md:rounded-2xl shadow-2xl overflow-hidden max-h-[90vh] overflow-y-auto">
                    <div class="p-5 md:p-6 border-b border-gray-100 flex justify-between items-center bg-blue-600 text-white sticky top-0 z-10">
                        <h2 class="text-lg font-bold flex items-center gap-3"><i class="fas fa-edit"></i> Edit Manager</h2>
                        <button @click="openEdit = false" class="text-white/60"><i class="fas fa-times"></i></button>
                    </div>
                    <form :action="'{{ url('master/user') }}/' + currData.id" method="POST" class="p-6 md:p-8 space-y-4">
                        @csrf @method('PUT')
                        <div>
                            <label class="block text-[10px] font-bold uppercase text-gray-400 mb-1">Nama Lengkap</label>
                            <input type="text" name="name" x-model="currData.name" required class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-sm focus:border-blue-500 outline-none transition-all">
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-[10px] font-bold uppercase text-gray-400 mb-1">NIK</label>
                                <input type="number" name="nik" x-model="currData.nik" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-sm focus:border-blue-500 outline-none transition-all font-mono">
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold uppercase text-gray-400 mb-1">WhatsApp</label>
                                <input type="text" name="no_hp" x-model="currData.no_hp" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-sm focus:border-blue-500 outline-none transition-all">
                            </div>
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold uppercase text-gray-400 mb-1">Email</label>
                            <input type="email" name="email" x-model="currData.email" required class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-sm focus:border-blue-500 outline-none transition-all">
                        </div>
                        <div class="flex gap-3 pt-4">
                            <button type="button" @click="openEdit = false" class="flex-1 py-3 text-sm font-bold text-gray-400">Batal</button>
                            <button type="submit" class="flex-[2] bg-blue-600 text-white py-3 rounded-xl text-sm font-bold">Update Akun</button>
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

    function confirmDelete(id) {
        Swal.fire({
            title: 'Hapus Manager?',
            text: "Akses sistem akan dicabut!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc2626',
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
