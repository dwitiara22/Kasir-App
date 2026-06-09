    @extends('layouts.app', ['activePage' => 'error'])

@section('content')
<div class="min-h-[80vh] flex items-center justify-center p-6 bg-slate-50">
    <div class="text-center max-w-md w-full">
        {{-- Ilustrasi Angka --}}
        <div class="relative mb-8">
            <h1 class="text-[120px] font-black text-slate-200 leading-none tracking-tighter">404</h1>
            <div class="absolute inset-0 flex items-center justify-center">
                <div class="p-5 bg-orange-100 text-orange-600 rounded-2xl shadow-xl rotate-12">
                    <i class="fas fa-search fa-3x"></i>
                </div>
            </div>
        </div>

        {{-- Pesan Error --}}
        <div class="space-y-3">
            <h2 class="text-2xl font-extrabold text-slate-800 tracking-tight uppercase">Halaman Tidak Ditemukan</h2>
            <p class="text-slate-500 text-sm leading-relaxed italic">
                Maaf, halaman yang Anda cari tidak ada atau mungkin sudah dipindahkan dari sistem Kopmart.
            </p>
        </div>

        {{-- Tombol Aksi --}}
        <div class="mt-10 flex flex-col sm:flex-row items-center justify-center gap-4">
            <a href="{{ route('dashboard') }}"
               class="w-full sm:w-auto px-8 py-3 bg-slate-900 text-white rounded-xl font-bold text-sm hover:bg-slate-800 transition shadow-lg shadow-slate-200 flex items-center justify-center gap-2">
                <i class="fas fa-home"></i> Ke Dashboard
            </a>
            <button onclick="window.history.back()"
                    class="w-full sm:w-auto px-8 py-3 bg-white text-slate-600 border border-slate-200 rounded-xl font-bold text-sm hover:bg-slate-50 transition flex items-center justify-center gap-2">
                <i class="fas fa-arrow-left"></i> Kembali
            </button>
        </div>

        {{-- Footer Error --}}
        <div class="mt-12">
            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest border-t border-slate-200 pt-6">
                Kopmart System Security & Analitik
            </p>
        </div>
    </div>
</div>
@endsection
