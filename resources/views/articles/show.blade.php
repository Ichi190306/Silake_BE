@extends('layouts.app')

@section('title', $article->title)
@section('meta_description', $article->excerpt)

@section('content')
    <section class="bg-gradient-to-r from-[#0b2c5f] via-[#0b5584] to-[#0d8a9e] text-white py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="text-xs sm:text-sm text-sky-200 mb-3 flex flex-wrap items-center gap-2">
                <a href="{{ route('home') }}" class="hover:text-white">Beranda</a>
                <span>/</span>
                <a href="{{ route('articles.index') }}" class="hover:text-white">Informasi</a>
                <span>/</span>
                <span class="text-white font-medium line-clamp-1">{{ $article->title }}</span>
            </nav>
            <h1 class="text-2xl sm:text-4xl font-extrabold tracking-tight max-w-4xl">{{ $article->title }}</h1>
            <div class="mt-3 flex flex-wrap items-center gap-4 text-xs sm:text-sm text-sky-100">
                <span>Dipublikasikan {{ $article->published_at?->translatedFormat('d F Y') }}</span>
                @if($article->author)
                    <span>•</span>
                    <span>Oleh {{ $article->author->name }}</span>
                @endif
            </div>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <article class="lg:col-span-8 bg-white rounded-2xl border border-sky-100 shadow-sm overflow-hidden">
                @if($article->thumbnail_url)
                    <div class="h-64 sm:h-96 w-full overflow-hidden bg-sky-50">
                        <img src="{{ $article->thumbnail_url }}" alt="{{ $article->title }}" class="w-full h-full object-cover">
                    </div>
                @endif

                <div class="p-6 sm:p-8">
                    <p class="text-base sm:text-lg font-medium text-[#0b2c5f] leading-relaxed bg-sky-50/70 border-l-4 border-[#0d8a9e] p-4 rounded-r-xl">
                        {{ $article->excerpt }}
                    </p>

                    <div class="mt-6 text-slate-700 leading-relaxed space-y-4 text-sm sm:text-base whitespace-pre-line">
                        {{ $article->content }}
                    </div>

                    <div class="mt-8 pt-6 border-t border-sky-100">
                        <a href="{{ route('articles.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-[#0b5584] hover:text-[#0d8a9e] transition">
                            ← Kembali ke Daftar Informasi
                        </a>
                    </div>
                </div>
            </article>

            <aside class="lg:col-span-4 space-y-6">
                <div class="bg-white rounded-2xl border border-sky-100 shadow-sm p-6">
                    <h2 class="text-lg font-bold text-[#0b2c5f] mb-4">Berita Terbaru Lainnya</h2>
                    <div class="space-y-3">
                        @forelse($recentArticles as $recent)
                            <a href="{{ route('articles.show', $recent->slug) }}" class="block p-3.5 rounded-xl border border-sky-100 hover:bg-sky-50 transition">
                                <p class="text-sm font-bold text-[#0b2c5f] line-clamp-2">{{ $recent->title }}</p>
                                <p class="mt-1 text-xs text-slate-500">{{ $recent->published_at?->translatedFormat('d F Y') }}</p>
                            </a>
                        @empty
                            <p class="text-sm text-slate-500">Belum ada berita lainnya.</p>
                        @endforelse
                    </div>
                </div>
            </aside>
        </div>
    </section>
@endsection
