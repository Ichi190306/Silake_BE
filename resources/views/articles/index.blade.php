@extends('layouts.app')

@section('title', 'Informasi & Berita')
@section('meta_description', 'Berita, kegiatan, dan pengumuman terbaru seputar layanan Keluarga Berencana di Kabupaten Tanjung Jabung Timur.')

@section('content')
    <section class="bg-gradient-to-r from-[#0b2c5f] via-[#0b5584] to-[#0d8a9e] text-white py-12 sm:py-14">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div>
                <span class="inline-block px-3 py-1 rounded-full bg-white/15 text-sky-100 text-xs font-semibold mb-3">
                    Berita &amp; Pengumuman
                </span>
                <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight">Informasi Terbaru</h1>
                <p class="mt-2.5 text-sky-100 max-w-2xl text-sm sm:text-base">
                    Ikuti perkembangan kegiatan, sosialisasi program, dan pengumuman resmi layanan KB di Tanjung Jabung Timur.
                </p>
            </div>

            <a href="{{ auth()->check() && auth()->user()?->is_admin ? route('admin.articles.index') : route('admin.login') }}"
               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white/15 hover:bg-white/25 border border-white/25 text-white text-xs sm:text-sm font-semibold transition shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                <span>{{ auth()->check() && auth()->user()?->is_admin ? 'Atur Berita' : 'Login Admin (Atur Berita)' }}</span>
            </a>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        {{-- Search Box --}}
        <form action="{{ route('articles.index') }}" method="GET" class="bg-white rounded-2xl border border-sky-100 shadow-xs p-4 sm:p-5 mb-8">
            <div class="flex flex-col sm:flex-row gap-3">
                <div class="relative flex-1">
                    <input type="search"
                           name="q"
                           value="{{ $search }}"
                           placeholder="Cari judul atau isi berita..."
                           class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-sky-200 bg-sky-50/40 text-sm text-[#0b2c5f] focus:outline-none focus:ring-2 focus:ring-[#0d7a94]/40">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z"/></svg>
                </div>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#0b5584] text-white text-sm font-semibold hover:bg-[#0b2c5f] transition">
                    Cari Berita
                </button>
                @if($search !== '')
                    <a href="{{ route('articles.index') }}" class="px-4 py-2.5 rounded-xl border border-sky-200 text-sm font-medium text-slate-600 hover:bg-sky-50 transition text-center">
                        Reset
                    </a>
                @endif
            </div>
        </form>

        {{-- Articles Grid --}}
        @if($articles->isEmpty())
            <div class="bg-white rounded-2xl border border-sky-100 p-12 text-center">
                <p class="text-base font-semibold text-[#0b2c5f]">Berita tidak ditemukan.</p>
                <a href="{{ route('articles.index') }}" class="mt-4 inline-flex items-center px-5 py-2.5 rounded-xl bg-[#0b5584] text-white text-sm font-semibold hover:bg-[#0b2c5f] transition">
                    Lihat Semua Berita
                </a>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($articles as $article)
                    <article class="bg-white rounded-2xl border border-sky-100 shadow-sm hover:shadow-lg transition-all duration-200 overflow-hidden flex flex-col silake-reveal">
                        <a href="{{ route('articles.show', $article->slug) }}" class="block h-48 bg-gradient-to-br from-sky-100 to-teal-50 overflow-hidden">
                            @if($article->thumbnail_url)
                                <img src="{{ $article->thumbnail_url }}"
                                     alt="{{ $article->title }}"
                                     loading="lazy"
                                     class="w-full h-full object-cover hover:scale-105 transition-transform duration-300">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-[#0b5584]/40">
                                    <svg class="w-12 h-12" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                                </div>
                            @endif
                        </a>

                        <div class="p-6 flex-1 flex flex-col">
                            <div class="flex items-center gap-2 text-xs text-slate-500">
                                <svg class="w-4 h-4 text-[#0d8a9e]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                <span>{{ $article->published_at?->translatedFormat('d F Y') }}</span>
                            </div>

                            <h2 class="mt-2.5 text-lg font-bold text-[#0b2c5f] leading-snug line-clamp-2">
                                <a href="{{ route('articles.show', $article->slug) }}" class="hover:text-[#0d7a94] transition">
                                    {{ $article->title }}
                                </a>
                            </h2>

                            <p class="mt-2.5 text-sm text-slate-600 leading-relaxed line-clamp-3 flex-1">
                                {{ $article->excerpt }}
                            </p>

                            <div class="mt-5 pt-4 border-t border-sky-100">
                                <a href="{{ route('articles.show', $article->slug) }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-[#0b5584] hover:text-[#0d8a9e] transition">
                                    <span>Baca Selengkapnya</span>
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                                </a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="mt-8">
                {{ $articles->links() }}
            </div>
        @endif
    </section>
@endsection
