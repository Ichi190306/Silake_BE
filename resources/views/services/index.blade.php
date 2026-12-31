@extends('layouts.app')

@section('title', 'Layanan KB')
@section('meta_description', 'Daftar lengkap layanan Keluarga Berencana yang tersedia melalui Silake Be Kabupaten Tanjung Jabung Timur.')

@section('content')
    <section class="bg-gradient-to-r from-[#0b2c5f] via-[#0b5584] to-[#0d8a9e] text-white py-12 sm:py-14">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <span class="inline-block px-3 py-1 rounded-full bg-white/15 text-sky-100 text-xs font-semibold mb-3">
                Informasi Layanan
            </span>
            <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight">Layanan Keluarga Berencana</h1>
            <p class="mt-2.5 text-sky-100 max-w-2xl text-sm sm:text-base">
                Temukan informasi jenis layanan KB yang tersedia beserta penjelasan dan ketentuan umum pendaftaran.
            </p>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        {{-- Filter & Search --}}
        <form action="{{ route('services.index') }}" method="GET" class="bg-white rounded-2xl border border-sky-100 shadow-xs p-4 sm:p-5 mb-8">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-3 items-center">
                <div class="md:col-span-6 relative">
                    <input type="search"
                           name="q"
                           value="{{ $search }}"
                           placeholder="Cari nama atau penjelasan layanan KB..."
                           class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-sky-200 bg-sky-50/40 text-sm text-[#0b2c5f] focus:outline-none focus:ring-2 focus:ring-[#0d7a94]/40">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z"/></svg>
                </div>

                <div class="md:col-span-4">
                    <select name="kategori" class="w-full px-3.5 py-2.5 rounded-xl border border-sky-200 bg-sky-50/40 text-sm text-[#0b2c5f] focus:outline-none focus:ring-2 focus:ring-[#0d7a94]/40">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat }}" @selected($category === $cat)>{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="md:col-span-2 flex gap-2">
                    <button type="submit" class="flex-1 px-4 py-2.5 rounded-xl bg-[#0b5584] text-white text-sm font-semibold hover:bg-[#0b2c5f] transition">
                        Filter
                    </button>
                    @if($search !== '' || $category !== '')
                        <a href="{{ route('services.index') }}" class="px-3 py-2.5 rounded-xl border border-sky-200 text-sm font-medium text-slate-600 hover:bg-sky-50 transition">
                            Reset
                        </a>
                    @endif
                </div>
            </div>
        </form>

        {{-- Services Grid --}}
        @if($services->isEmpty())
            <div class="bg-white rounded-2xl border border-sky-100 p-12 text-center">
                <p class="text-base font-semibold text-[#0b2c5f]">Belum ada layanan KB yang sesuai dengan pencarian Anda.</p>
                <a href="{{ route('services.index') }}" class="mt-4 inline-flex items-center px-5 py-2.5 rounded-xl bg-[#0b5584] text-white text-sm font-semibold hover:bg-[#0b2c5f] transition">
                    Tampilkan Semua Layanan
                </a>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($services as $service)
                    <article class="bg-white rounded-2xl border border-sky-100 shadow-sm hover:shadow-lg transition-all duration-200 flex flex-col overflow-hidden silake-reveal">
                        <div class="h-44 bg-gradient-to-br from-sky-100 via-sky-50 to-teal-50 relative overflow-hidden flex items-center justify-center">
                            @if($service->image_url)
                                <img src="{{ $service->image_url }}"
                                     alt="{{ $service->name }}"
                                     loading="lazy"
                                     class="w-full h-full object-cover">
                            @else
                                <div class="flex flex-col items-center text-[#0b5584]/70">
                                    <div class="w-16 h-16 rounded-2xl bg-white/80 shadow-xs flex items-center justify-center">
                                        <svg class="w-9 h-9 text-[#0d8a9e]" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" clip-rule="evenodd"/></svg>
                                    </div>
                                </div>
                            @endif

                            @if($service->category)
                                <span class="absolute top-3 left-3 px-3 py-1 rounded-full bg-white/95 text-[#0b5584] text-xs font-semibold shadow-xs">
                                    {{ $service->category }}
                                </span>
                            @endif
                        </div>

                        <div class="p-6 flex-1 flex flex-col">
                            <h2 class="text-lg font-bold text-[#0b2c5f] leading-snug">
                                <a href="{{ route('services.show', $service->slug) }}" class="hover:text-[#0d7a94] transition">
                                    {{ $service->name }}
                                </a>
                            </h2>

                            <p class="mt-2.5 text-sm text-slate-600 leading-relaxed flex-1">
                                {{ $service->short_description }}
                            </p>

                            @if($service->requirements)
                                <div class="mt-4 p-3 rounded-xl bg-sky-50/80 border border-sky-100">
                                    <p class="text-[11px] font-bold uppercase tracking-wider text-[#0b5584]">Persyaratan / Ketentuan</p>
                                    <p class="mt-1 text-xs text-slate-600 leading-relaxed">{{ $service->requirements }}</p>
                                </div>
                            @endif

                            <div class="mt-5 pt-4 border-t border-sky-100 flex items-center justify-between gap-3">
                                <a href="{{ route('services.show', $service->slug) }}"
                                   class="text-sm font-semibold text-[#0b5584] hover:text-[#0d8a9e] transition">
                                    Detail Layanan →
                                </a>
                                <a href="{{ route('registration') }}"
                                   class="inline-flex items-center px-4 py-2 rounded-xl bg-[#0d8a9e] text-white text-xs sm:text-sm font-semibold hover:bg-[#0b5584] transition">
                                    Daftar Layanan
                                </a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </section>
@endsection
