@extends('layouts.app', ['activePage' => 'master.kategori'])

@section('content')
<div class="p-6" x-data="{ openAdd: false, openEdit: false, currNama: '', currId: '' }">

    {{-- Header & Tombol Tambah --}}
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-4">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Master Kategori</h2>
            <p class="text-sm text-slate-500">Kelola pengelompokan produk koperasi dengan mudah.</p>
        </div>
        <button @click="openAdd = true"
                class="bg-orange-600 hover:bg-orange-700 text-white px-5 py-2.5 rounded-lg flex items-center gap-2 transition-all shadow-lg shadow-orange-200 group">
            <i class="fas fa-plus group-hover:rotate-90 transition-transform"></i>
            <span class="font-semibold">Tambah Kategori</span>
        </button>
    </div>

    {{-- Tabel Kategori --}}
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-slate-50 border-b border-slate-200">
                    <tr>
                        <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-slate-500 w-16">No</th>
                        <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-slate-500">Nama Kategori</th>
                        <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-slate-500 w-40 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($kategori as $index => $item)
                    <tr class="hover:bg-slate-50/80 transition-colors">
                        <td class="px-6 py-4 text-sm text-slate-600 font-medium">{{ $index + 1 }}</td>
                        <td class="px-6 py-4 text-sm font-semibold text-slate-800">{{ $item->nama_kategori }}</td>
                        <td class="px-6 py-4 text-sm text-center">
                            <div class="flex justify-center gap-3">
                                {{-- Button Edit --}}
                                <button @click="openEdit = true; currNama = '{{ $item->nama_kategori }}'; currId = '{{ $item->id }}'"
                                        class="p-2 text-blue-600 bg-blue-50 hover:bg-blue-600 hover:text-white rounded-lg transition-all"
                                        title="Edit Kategori">
                                    <i class="fas fa-edit"></i>
                                </button>

                                {{-- Button Hapus --}}
                                <button type="button"
                                        onclick="confirmDelete('{{ $item->id }}')"
                                        class="p-2 text-red-600 bg-red-50 hover:bg-red-600 hover:text-white rounded-lg transition-all"
                                        title="Hapus Kategori">
                                    <i class="fas fa-trash"></i>
                                </button>

                                <form id="delete-form-{{ $item->id }}" action="{{ route('master.kategori.destroy', $item->id) }}" method="POST" class="hidden">
                                    @csrf @method('DELETE')
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="px-6 py-12 text-center">
                            <div class="flex flex-col items-center">
                                <i class="fas fa-folder-open text-slate-300 text-4xl mb-3"></i>
                                <p class="text-slate-400 italic">Belum ada data kategori tersedia.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- MODAL TAMBAH --}}
    <div x-show="openAdd"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 scale-95"
         x-transition:enter-end="opacity-100 scale-100"
         x-cloak
         class="fixed inset-0 z-[9999] flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm">
        <div @click.away="openAdd = false" class="bg-white rounded-2xl shadow-2xl w-full max-w-md overflow-hidden transform transition-all">
            <div class="p-6 border-b border-slate-100 flex justify-between items-center bg-orange-600 text-white">
                <div class="flex items-center gap-3">
                    <i class="fas fa-plus-circle text-xl"></i>
                    <h3 class="font-bold text-lg">Tambah Kategori</h3>
                </div>
                <button @click="openAdd = false" class="text-white/80 hover:text-white transition-colors">
                    <i class="fas fa-times text-lg"></i>
                </button>
            </div>
            <form action="{{ route('master.kategori.store') }}" method="POST" class="p-6">
                @csrf
                <div class="mb-5">
                    <label class="block text-sm font-bold text-slate-700 mb-2">Nama Kategori</label>
                    <input type="text" name="nama_kategori" required autofocus
                           class="w-full px-4 py-2.5 border border-slate-300 rounded-xl focus:ring-4 focus:ring-orange-500/10 focus:border-orange-500 focus:outline-none transition-all"
                           placeholder="Masukkan nama kategori baru...">
                    @error('nama_kategori')
                        <span class="text-red-500 text-xs mt-1">{{ $message }}</span>
                    @enderror
                </div>
                <div class="flex justify-end gap-3">
                    <button type="button" @click="openAdd = false" class="px-5 py-2.5 text-slate-600 font-semibold hover:bg-slate-100 rounded-xl transition-colors">Batal</button>
                    <button type="submit" class="px-5 py-2.5 bg-orange-600 text-white font-bold rounded-xl hover:bg-orange-700 shadow-lg shadow-orange-200 transition-all">Simpan Kategori</button>
                </div>
            </form>
        </div>
    </div>

    {{-- MODAL EDIT --}}
    <div x-show="openEdit"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 scale-95"
         x-transition:enter-end="opacity-100 scale-100"
         x-cloak
         class="fixed inset-0 z-[9999] flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm">
        <div @click.away="openEdit = false" class="bg-white rounded-2xl shadow-2xl w-full max-w-md overflow-hidden transform transition-all">
            <div class="p-6 border-b border-slate-100 flex justify-between items-center bg-blue-600 text-white">
                <div class="flex items-center gap-3">
                    <i class="fas fa-edit text-xl"></i>
                    <h3 class="font-bold text-lg">Ubah Data Kategori</h3>
                </div>
                <button @click="openEdit = false" class="text-white/80 hover:text-white transition-colors">
                    <i class="fas fa-times text-lg"></i>
                </button>
            </div>
            <form :action="'{{ url('master/kategori') }}/' + currId" method="POST" class="p-6">
                @csrf @method('PUT')
                <div class="mb-5">
                    <label class="block text-sm font-bold text-slate-700 mb-2">Nama Kategori</label>
                    <input type="text" name="nama_kategori" required x-model="currNama"
                           class="w-full px-4 py-2.5 border border-slate-300 rounded-xl focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 focus:outline-none transition-all">
                </div>
                <div class="flex justify-end gap-3">
                    <button type="button" @click="openEdit = false" class="px-5 py-2.5 text-slate-600 font-semibold hover:bg-slate-100 rounded-xl transition-colors">Batal</button>
                    <button type="submit" class="px-5 py-2.5 bg-blue-600 text-white font-bold rounded-xl hover:bg-blue-700 shadow-lg shadow-blue-200 transition-all">Update Perubahan</button>
                </div>
            </form>
        </div>
    </div>

</div>

{{-- SCRIPT SWEETALERT2 --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    // 1. Alert Success/Error dari Session
    @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: "{{ session('success') }}",
            showConfirmButton: false,
            timer: 2500,
            background: '#ffffff',
            iconColor: '#ea580c',
            customClass: {
                popup: 'rounded-2xl'
            }
        });
    @endif

    @if($errors->any())
        Swal.fire({
            icon: 'error',
            title: 'Oops...',
            text: "{{ $errors->first() }}",
            confirmButtonColor: '#ef4444',
            customClass: {
                popup: 'rounded-2xl'
            }
        });
    @endif

    // 2. Konfirmasi Hapus
    function confirmDelete(id) {
        Swal.fire({
            title: 'Apakah anda yakin?',
            text: "Data kategori yang dihapus tidak dapat dikembalikan!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal',
            reverseButtons: true,
            customClass: {
                popup: 'rounded-2xl',
                confirmButton: 'rounded-xl px-5 py-2.5',
                cancelButton: 'rounded-xl px-5 py-2.5'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('delete-form-' + id).submit();
            }
        })
    }
</script>
@endsection
