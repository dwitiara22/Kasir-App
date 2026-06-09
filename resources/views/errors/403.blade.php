@extends('layouts.app', ['activePage' => 'error'])

@section('content')
<div class="min-h-[80vh] flex items-center justify-center p-6 bg-slate-50">
    <div class="text-center max-w-md w-full">
        <div class="relative mb-8">
            <h1 class="text-[120px] font-black text-slate-200 leading-none tracking-tighter">403</h1>
            <div class="absolute inset-0 flex items-center justify-center">
                <div class="p-5 bg-slate-900 text-red-500 rounded-2xl shadow-xl">
                    <i class="fas fa-user-shield fa-3x"></i>
                </div>
            </div>
        </div>

        <div class="space-y-3">
            <h2 class="text-2xl font-extrabold text-slate-800 tracking-tight uppercase">Akses Terbatas</h2>
            <p class="text-slate-500 text-sm leading-relaxed italic">
                Anda tidak memiliki izin untuk mengakses area ini. Area ini hanya khusus untuk Kasir atau Manager.
            </p>
        </div>

        <div class="mt-10">
            <a href="{{ route('dashboard') }}"
               class="px-10 py-3 bg-slate-900 text-white rounded-xl font-bold text-sm hover:bg-slate-800 transition">
                Kembali ke Dashboard
            </a>
        </div>
    </div>
</div>
@endsection
