@extends('layouts.app')

@section('title', $service->name)
@section('meta_description', $service->short_description)

@section('content')
    <section class="bg-gradient-to-r from-[#0b2c5f] via-[#0b5584] to-[#0d8a9e] text-white py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="text-xs sm:text-sm text-sky-200 mb-3 flex items-center gap-2">
                <a href="{{ route('home') }}" class="hover:text-white">Beranda</a>
                <span>/</span>
                <a href="{{ route('services.index') }}" class="hover:text-white">Layanan KB</a>
                <span>/</span>
                <span class="text-white font-medium">{{ $service->name }}</span>
            </nav>
            <h1 class="text-2xl sm:text-4xl font-extrabold tracking-tight">{{ $service->name }}</h1>
            @if($service->category)
                <span class="mt-3 inline-block px-3 py-1 rounded-full bg-white/15 text-sky-100 text-xs font-semibold">
                    {{ $service->category }}
                </span>
            @endif
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <div class="lg:col-span-8 bg-white rounded-2xl border border-sky-100 shadow-sm overflow-hidden">
                @if($service->image_url)
                    <div class="h-64 sm:h-80 w-full overflow-hidden bg-sky-50">
                        <img src="{{ $service->image_url }}" alt="{{ $service->name }}" class="w-full h-full object-cover">
                    </div>
                @endif

                <div class="p-6 sm:p-8">
                    <h2 class="text-xl font-bold text-[#0b2c5f]">Penjelasan Layanan</h2>
                    <div class="mt-3 text-slate-700 leading-relaxed space-y-4 text-sm sm:text-base whitespace-pre-line">
                        {{ $service->description }}
                    </div>

                    @if($service->requirements)
                        <div class="mt-7 p-5 rounded-2xl bg-sky-50 border border-sky-100">
                            <h3 class="text-sm font-bold uppercase tracking-wider text-[#0b5584]">Persyaratan &amp; Ketentuan</h3>
                            <p class="mt-2 text-sm text-slate-700 leading-relaxed whitespace-pre-line">{{ $service->requirements }}</p>
                        </div>
                    @endif

                    <div class="mt-8 pt-6 border-t border-sky-100 flex flex-wrap items-center justify-between gap-4">
                        <a href="{{ route('services.index') }}" class="text-sm font-semibold text-slate-600 hover:text-[#0b2c5f] transition">
                            ← Kembali ke Daftar Layanan
                        </a>
                        <a href="{{ route('registration') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-gradient-to-r from-[#0b5584] to-[#0d8a9e] text-white font-semibold text-sm shadow-md hover:shadow-lg transition">
                            <span>Daftar Layanan Ini</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                        </a>
                    </div>
                </div>
            </div>

            <aside class="lg:col-span-4 space-y-6">
                <div class="bg-white rounded-2xl border border-sky-100 shadow-sm p-6">
                    <h3 class="text-lg font-bold text-[#0b2c5f] mb-4">Layanan KB Lainnya</h3>
                    <div class="space-y-3">
                        @foreach($otherServices as $other)
                            <a href="{{ route('services.show', $other->slug) }}" class="block p-3.5 rounded-xl border border-sky-100 hover:bg-sky-50 transition">
                                <p class="text-sm font-bold text-[#0b2c5f]">{{ $other->name }}</p>
                                <p class="mt-1 text-xs text-slate-500 line-clamp-2">{{ $other->short_description }}</p>
                            </a>
                        @endforeach
                    </div>
                </div>
            </aside>
        </div>
    </section>
@endsection
