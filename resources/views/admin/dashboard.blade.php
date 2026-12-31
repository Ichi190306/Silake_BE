@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page_title', 'Ringkasan Sistem')

@section('content')
    {{-- Welcome Banner --}}
    <div class="mb-7 rounded-3xl bg-gradient-to-r from-[#08244b] via-[#0b5584] to-[#0d8a9e] text-white p-6 sm:p-8 shadow-lg shadow-sky-900/15 relative overflow-hidden">
        <div class="absolute -right-10 -top-10 w-48 h-48 rounded-full bg-white/10 pointer-events-none"></div>
        <div class="relative z-10 flex flex-col lg:flex-row lg:items-center justify-between gap-5">
            <div>
                <span class="inline-block px-3 py-1 rounded-full bg-white/15 text-sky-100 text-xs font-semibold mb-2.5">
                    Panel Pengelola Silake Be
                </span>
                <h2 class="text-xl sm:text-2xl font-extrabold tracking-tight">
                    Selamat Datang, {{ auth()->user()->name }}
                </h2>
                <p class="mt-1.5 text-sm text-sky-100/90 max-w-2xl">
                    Kelola berita kegiatan, daftar layanan KB, tautan Google Form pendaftaran, serta informasi kontak resmi Kabupaten Tanjung Jabung Timur dari satu tempat.
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                <a href="{{ route('admin.articles.create') }}"
                   class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white text-[#0b2c5f] text-xs sm:text-sm font-bold shadow-sm hover:bg-sky-50 transition">
                    <svg class="w-4 h-4 text-[#0b5584]" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                    <span>Tambah Berita</span>
                </a>
                <a href="{{ route('admin.services.create') }}"
                   class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white/15 hover:bg-white/25 border border-white/25 text-white text-xs sm:text-sm font-semibold transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                    <span>Tambah Layanan</span>
                </a>
            </div>
        </div>
    </div>

    {{-- Stat Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
        <div class="bg-white rounded-2xl border border-sky-100 p-5 shadow-xs hover:shadow-md hover:-translate-y-0.5 transition-all duration-200">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Layanan KB</p>
                    <p class="mt-2 text-3xl font-extrabold text-[#0b2c5f]">
                        {{ $stats['services_active'] }}
                        <span class="text-sm font-medium text-slate-400">/ {{ $stats['services_total'] }}</span>
                    </p>
                </div>
                <span class="w-11 h-11 rounded-2xl bg-sky-50 text-[#0b5584] flex items-center justify-center">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" clip-rule="evenodd"/></svg>
                </span>
            </div>
            <a href="{{ route('admin.services.index') }}" class="mt-3 inline-flex items-center gap-1 text-xs font-semibold text-[#0b5584] hover:text-[#0d8a9e] transition">
                <span>Kelola Layanan KB</span>
                <span>→</span>
            </a>
        </div>

        <div class="bg-white rounded-2xl border border-sky-100 p-5 shadow-xs hover:shadow-md hover:-translate-y-0.5 transition-all duration-200">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Berita &amp; Informasi</p>
                    <p class="mt-2 text-3xl font-extrabold text-[#0b2c5f]">
                        {{ $stats['articles_published'] }}
                        <span class="text-sm font-medium text-slate-400">/ {{ $stats['articles_total'] }}</span>
                    </p>
                </div>
                <span class="w-11 h-11 rounded-2xl bg-teal-50 text-[#0d8a9e] flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                </span>
            </div>
            <a href="{{ route('admin.articles.index') }}" class="mt-3 inline-flex items-center gap-1 text-xs font-semibold text-[#0d8a9e] hover:text-[#0b5584] transition">
                <span>Atur Berita</span>
                <span>→</span>
            </a>
        </div>

        <div class="bg-white rounded-2xl border border-sky-100 p-5 shadow-xs hover:shadow-md hover:-translate-y-0.5 transition-all duration-200">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Google Form</p>
                    <p class="mt-2.5 inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold {{ $stats['google_form_configured'] ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                        <span class="w-2 h-2 rounded-full {{ $stats['google_form_configured'] ? 'bg-emerald-500' : 'bg-amber-500' }}"></span>
                        {{ $stats['google_form_configured'] ? 'Aktif & Terhubung' : 'Belum Diatur' }}
                    </p>
                </div>
                <span class="w-11 h-11 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </span>
            </div>
            <a href="{{ route('admin.settings.edit') }}" class="mt-4 inline-flex items-center gap-1 text-xs font-semibold text-[#0b5584] hover:text-[#0d8a9e] transition">
                <span>Ubah Link Form</span>
                <span>→</span>
            </a>
        </div>

        <div class="bg-white rounded-2xl border border-sky-100 p-5 shadow-xs hover:shadow-md hover:-translate-y-0.5 transition-all duration-200">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Kontak &amp; Situs</p>
                    <p class="mt-2 text-sm font-bold text-[#0b2c5f] line-clamp-1">
                        {{ $siteSettings['whatsapp_number'] ?? '0812-3456-7890' }}
                    </p>
                    <p class="text-xs text-slate-500 mt-0.5 line-clamp-1">
                        {{ $siteSettings['service_hours'] ?? 'Senin – Jumat' }}
                    </p>
                </div>
                <span class="w-11 h-11 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/></svg>
                </span>
            </div>
            <a href="{{ route('admin.settings.edit') }}" class="mt-3 inline-flex items-center gap-1 text-xs font-semibold text-[#0b5584] hover:text-[#0d8a9e] transition">
                <span>Pengaturan Website</span>
                <span>→</span>
            </a>
        </div>
    </div>

    {{-- Recent Lists --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-2xl border border-sky-100 shadow-xs overflow-hidden">
            <div class="px-6 py-4 border-b border-sky-100 flex items-center justify-between bg-sky-50/40">
                <h2 class="text-base font-bold text-[#0b2c5f]">Berita &amp; Informasi Terbaru</h2>
                <a href="{{ route('admin.articles.index') }}" class="text-xs font-semibold text-[#0b5584] hover:underline">Kelola Semua →</a>
            </div>
            <div class="divide-y divide-slate-100 px-6">
                @forelse($latestArticles as $article)
                    <div class="py-3.5 flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="w-11 h-11 rounded-xl bg-sky-50 border border-sky-100 overflow-hidden shrink-0 flex items-center justify-center">
                                @if($article->thumbnail_url)
                                    <img src="{{ $article->thumbnail_url }}" alt="" class="w-full h-full object-cover">
                                @else
                                    <svg class="w-5 h-5 text-[#0b5584]/40" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                                @endif
                            </div>
                            <div class="min-w-0">
                                <p class="text-sm font-semibold text-[#0b2c5f] truncate">{{ $article->title }}</p>
                                <div class="mt-0.5 flex items-center gap-2 text-xs text-slate-500">
                                    <span>{{ $article->published_at?->translatedFormat('d M Y') }}</span>
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold {{ $article->is_published ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                                        {{ $article->is_published ? 'Terbit' : 'Draft' }}
                                    </span>
                                </div>
                            </div>
                        </div>
                        <a href="{{ route('admin.articles.edit', $article) }}"
                           class="px-3 py-1.5 rounded-lg bg-sky-50 text-[#0b5584] text-xs font-semibold hover:bg-[#0b5584] hover:text-white transition shrink-0">
                            Edit
                        </a>
                    </div>
                @empty
                    <p class="text-sm text-slate-500 py-6 text-center">Belum ada berita.</p>
                @endforelse
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-sky-100 shadow-xs overflow-hidden">
            <div class="px-6 py-4 border-b border-sky-100 flex items-center justify-between bg-sky-50/40">
                <h2 class="text-base font-bold text-[#0b2c5f]">Daftar Layanan KB</h2>
                <a href="{{ route('admin.services.index') }}" class="text-xs font-semibold text-[#0b5584] hover:underline">Kelola Semua →</a>
            </div>
            <div class="divide-y divide-slate-100 px-6">
                @forelse($latestServices as $service)
                    <div class="py-3.5 flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="w-11 h-11 rounded-xl bg-teal-50 border border-teal-100 overflow-hidden shrink-0 flex items-center justify-center">
                                @if($service->image_url)
                                    <img src="{{ $service->image_url }}" alt="" class="w-full h-full object-cover">
                                @else
                                    <svg class="w-5 h-5 text-[#0d8a9e]/60" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" clip-rule="evenodd"/></svg>
                                @endif
                            </div>
                            <div class="min-w-0">
                                <p class="text-sm font-semibold text-[#0b2c5f] truncate">{{ $service->name }}</p>
                                <div class="mt-0.5 flex items-center gap-2 text-xs text-slate-500">
                                    <span>{{ $service->category ?? 'Umum' }}</span>
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold {{ $service->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                                        {{ $service->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </div>
                            </div>
                        </div>
                        <a href="{{ route('admin.services.edit', $service) }}"
                           class="px-3 py-1.5 rounded-lg bg-sky-50 text-[#0b5584] text-xs font-semibold hover:bg-[#0b5584] hover:text-white transition shrink-0">
                            Edit
                        </a>
                    </div>
                @empty
                    <p class="text-sm text-slate-500 py-6 text-center">Belum ada layanan KB.</p>
                @endforelse
            </div>
        </div>
    </div>
@endsection
