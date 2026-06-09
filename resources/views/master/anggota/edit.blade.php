@extends('layouts.app', ['activePage' => 'master.anggota'])

@section('content')
{{-- Kontainer Utama --}}
<div class="p-4 md:p-6 min-h-screen bg-slate-50">

    {{-- Header Section --}}
    <div class="mb-6 flex items-center gap-4">
        <a href="{{ route('master.anggota.index') }}"
           class="h-11 w-11 flex items-center justify-center rounded-xl bg-white border border-slate-200 text-slate-600 hover:bg-orange-50 hover:text-orange-600 shadow-sm transition-all active:scale-90">
            <i class="fas fa-arrow-left"></i>
        </a>
        <div>
            <h2 class="text-xl md:text-2xl font-bold text-slate-800 leading-tight">Edit Anggota</h2>
            <p class="text-xs md:text-sm text-slate-500">Memperbarui informasi anggota: <span class="font-semibold text-orange-600">{{ $anggota->nama }}</span></p>
        </div>
    </div>

    {{-- Form Card --}}
    <div class="w-full max-w-4xl bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">

        {{-- Banner Info --}}
        <div class="bg-blue-50 border-b border-blue-100 px-5 py-3">
            <p class="text-[11px] md:text-xs text-blue-700 flex items-center gap-2 font-medium">
                <i class="fas fa-edit"></i>
                Anda sedang mengubah data yang sudah ada di sistem.
            </p>
        </div>

        {{-- PERBAIKAN: Menambahkan Route Update dan ID Anggota --}}
        <form action="{{ route('master.anggota.update', $anggota->id) }}" method="POST" class="p-5 md:p-8">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-10 gap-y-5">

                {{-- No Anggota --}}
                <div class="flex flex-col gap-1.5">
                    <label class="text-xs md:text-sm font-bold text-slate-700">
                        No. Anggota <span class="text-red-500">*</span>
                    </label>
                    <div class="relative group">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400 group-focus-within:text-orange-500 transition-colors">
                            <i class="fas fa-id-badge text-sm"></i>
                        </span>
                        {{-- Data ditampilkan menggunakan value="{{ old(..., $anggota->field) }}" --}}
                        <input type="text" name="no_anggota" value="{{ old('no_anggota', $anggota->no_anggota) }}" placeholder="AGT-001"
                            class="w-full pl-11 pr-4 py-3 rounded-xl border @error('no_anggota') border-red-400 bg-red-50 @else border-slate-200 @enderror focus:ring-4 focus:ring-orange-500/10 focus:border-orange-500 transition-all outline-none text-sm md:text-base font-mono" required>
                    </div>
                    @error('no_anggota') <p class="text-red-500 text-[11px] mt-1 font-medium italic">{{ $message }}</p> @enderror
                </div>

                {{-- Nama Lengkap --}}
                <div class="flex flex-col gap-1.5">
                    <label class="text-xs md:text-sm font-bold text-slate-700">
                        Nama Lengkap <span class="text-red-500">*</span>
                    </label>
                    <div class="relative group">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400 group-focus-within:text-orange-500 transition-colors">
                            <i class="fas fa-user text-sm"></i>
                        </span>
                        <input type="text" name="nama" value="{{ old('nama', $anggota->nama) }}" placeholder="Nama Sesuai Identitas"
                            class="w-full pl-11 pr-4 py-3 rounded-xl border @error('nama') border-red-400 bg-red-50 @else border-slate-200 @enderror focus:ring-4 focus:ring-orange-500/10 focus:border-orange-500 transition-all outline-none text-sm md:text-base" required>
                    </div>
                    @error('nama') <p class="text-red-500 text-[11px] mt-1 font-medium italic">{{ $message }}</p> @enderror
                </div>

                {{-- NIK --}}
                <div class="flex flex-col gap-1.5">
                    <label class="text-xs md:text-sm font-bold text-slate-700">NIK (16 Digit)</label>
                    <div class="relative group">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400 group-focus-within:text-orange-500 transition-colors">
                            <i class="fas fa-fingerprint text-sm"></i>
                        </span>
                        <input type="text" name="nik" id="nik" maxlength="16" value="{{ old('nik', $anggota->nik) }}" placeholder="Nomor KTP"
                            oninput="this.value = this.value.replace(/[^0-9]/g, '');"
                            class="w-full pl-11 pr-4 py-3 rounded-xl border border-slate-200 focus:ring-4 focus:ring-orange-500/10 focus:border-orange-500 transition-all outline-none text-sm md:text-base">
                    </div>
                    <div class="flex justify-end">
                        <span id="nik_counter" class="text-[10px] font-bold text-slate-400 bg-slate-100 px-2 py-0.5 rounded-full mt-1.5 transition-all">0 / 16</span>
                    </div>
                    @error('nik') <p class="text-red-500 text-[11px] font-medium italic">{{ $message }}</p> @enderror
                </div>

                {{-- No HP --}}
                <div class="flex flex-col gap-1.5">
                    <label class="text-xs md:text-sm font-bold text-slate-700 uppercase tracking-wider text-[10px]">No. WhatsApp</label>
                    <div class="relative group">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400 group-focus-within:text-orange-500 transition-colors">
                            <i class="fab fa-whatsapp text-base"></i>
                        </span>
                        <input type="tel" name="no_hp" value="{{ old('no_hp', $anggota->no_hp) }}" placeholder="08xxxx"
                            oninput="this.value = this.value.replace(/[^0-9]/g, '');"
                            class="w-full pl-11 pr-4 py-3 rounded-xl border border-slate-200 focus:ring-4 focus:ring-orange-500/10 focus:border-orange-500 transition-all outline-none text-sm md:text-base">
                    </div>
                </div>

                {{-- Alamat --}}
                <div class="md:col-span-2 flex flex-col gap-1.5">
                    <label class="text-xs md:text-sm font-bold text-slate-700">Alamat Lengkap</label>
                    <textarea name="alamat" rows="3" placeholder="Jl. Raya No. X..."
                        class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-4 focus:ring-orange-500/10 focus:border-orange-500 transition-all outline-none resize-none text-sm md:text-base">{{ old('alamat', $anggota->alamat) }}</textarea>
                </div>
            </div>

            {{-- Footer Action --}}
            <div class="flex flex-col-reverse md:flex-row items-center justify-end gap-3 mt-10 pt-6 border-t border-slate-50">
                <a href="{{ route('master.anggota.index') }}"
                    class="w-full md:w-auto text-center px-8 py-3 rounded-xl border border-slate-200 text-slate-600 font-bold hover:bg-slate-50 transition-all active:scale-95 text-sm md:text-base">
                    Batal
                </a>
                <button type="submit"
                    class="w-full md:w-auto px-10 py-3 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold shadow-lg shadow-blue-200 transition-all active:scale-95 flex items-center justify-center gap-2 text-sm md:text-base border-none outline-none">
                    <i class="fas fa-sync-alt text-white"></i>
                    <span class="text-white">Simpan Perubahan</span>
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    const nikInput = document.getElementById('nik');
    const nikCounter = document.getElementById('nik_counter');

    function updateNikCounter() {
        const length = nikInput.value.length;
        nikCounter.textContent = `${length} / 16`;
        if(length === 16) {
            nikCounter.classList.replace('text-slate-400', 'text-green-600');
            nikCounter.classList.replace('bg-slate-100', 'bg-green-50');
        } else {
            nikCounter.classList.replace('text-green-600', 'text-slate-400');
            nikCounter.classList.replace('bg-green-50', 'bg-slate-100');
        }
    }

    nikInput.addEventListener('input', updateNikCounter);
    window.addEventListener('DOMContentLoaded', updateNikCounter);
</script>
@endsection
