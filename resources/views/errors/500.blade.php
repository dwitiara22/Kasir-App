@extends('layouts.app', ['activePage' => 'error'])

@section('content')
<div class="min-h-[80vh] flex items-center justify-center p-6 bg-slate-50">
    <div class="text-center max-w-md w-full">
        <div class="relative mb-8">
            <h1 class="text-[120px] font-black text-slate-200 leading-none tracking-tighter">500</h1>
            <div class="absolute inset-0 flex items-center justify-center">
                <div class="p-5 bg-red-100 text-red-600 rounded-2xl shadow-xl -rotate-12">
                    <i class="fas fa-tools fa-3x"></i>
                </div>
            </div>
        </div>

        <div class="space-y-3">
            <h2 class="text-2xl font-extrabold text-slate-800 tracking-tight uppercase">Kesalahan Sistem</h2>
            <p class="text-slate-500 text-sm leading-relaxed italic">
                Terjadi kendala internal pada server. Tim teknis sedang memperbaikinya. Silakan coba lagi nanti.
            </p>
        </div>

        <div class="mt-10">
            <a href="{{ route('dashboard') }}"
               class="inline-flex items-center gap-2 px-10 py-3 bg-orange-600 text-white rounded-xl font-bold text-sm hover:bg-orange-700 transition shadow-lg shadow-orange-200">
                <i class="fas fa-sync"></i> Segarkan Halaman
            </a>
        </div>
    </div>
</div>
@endsection 
