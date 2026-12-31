<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @php
        $siteName = $siteSettings['site_name'] ?? 'Silake Be';
        $siteSubtitle = $siteSettings['site_subtitle'] ?? 'Sistem Informasi Layanan Keluarga Berencana';
        $pageTitle = trim($__env->yieldContent('title'));
        $fullTitle = $pageTitle ? "{$pageTitle} — {$siteName}" : "{$siteName} — {$siteSubtitle}";
        $metaDesc = trim($__env->yieldContent('meta_description')) ?: ($siteSettings['hero_description'] ?? 'Sistem Informasi Layanan Keluarga Berencana Kabupaten Tanjung Jabung Timur.');
    @endphp

    <title>{{ $fullTitle }}</title>
    <meta name="description" content="{{ $metaDesc }}">
    <meta property="og:title" content="{{ $fullTitle }}">
    <meta property="og:description" content="{{ $metaDesc }}">
    <meta property="og:type" content="website">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-[#f3f8fc] text-[#0b2c5f] antialiased selection:bg-[#0d7a94] selection:text-white">
    {{-- Header / Navbar --}}
    <header class="sticky top-0 z-50 bg-white/95 backdrop-blur-md border-b border-sky-100/80 shadow-xs">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-18 gap-4">
                {{-- Brand Logo --}}
                <a href="{{ route('home') }}" class="flex items-center gap-3 shrink-0 group">
                    <div class="w-11 h-11 rounded-xl bg-sky-50/70 border border-sky-100 p-1 flex items-center justify-center shadow-xs group-hover:scale-105 transition-transform duration-200">
                        <img src="{{ asset('images/logo-silake-be.png') }}" alt="Logo {{ $siteName }}" class="w-full h-full object-contain">
                    </div>
                    <div class="leading-tight">
                        <span class="block text-xl font-bold tracking-tight text-[#0b2c5f]">{{ $siteName }}</span>
                        <span class="block text-[11px] font-medium text-slate-500 max-w-[190px] leading-snug">{{ $siteSubtitle }}</span>
                    </div>
                </a>

                {{-- Desktop Navigation (5 Menu) --}}
                <nav class="hidden lg:flex items-center gap-1.5" aria-label="Navigasi Utama">
                    <a href="{{ route('home') }}"
                       class="inline-flex items-center gap-2 px-3.5 py-2 rounded-full text-sm font-medium transition-all duration-200 {{ request()->routeIs('home') ? 'bg-[#0b5584] text-white shadow-sm' : 'text-[#0b2c5f] hover:bg-sky-50 hover:text-[#0d7a94]' }}">
                        <svg class="w-4 h-4 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/></svg>
                        <span>Beranda</span>
                    </a>

                    <a href="{{ route('services.index') }}"
                       class="inline-flex items-center gap-2 px-3.5 py-2 rounded-full text-sm font-medium transition-all duration-200 {{ request()->routeIs('services.*') ? 'bg-[#0b5584] text-white shadow-sm' : 'text-[#0b2c5f] hover:bg-sky-50 hover:text-[#0d7a94]' }}">
                        <svg class="w-4 h-4 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" clip-rule="evenodd"/></svg>
                        <span>Layanan KB</span>
                    </a>

                    <a href="{{ route('registration') }}"
                       class="inline-flex items-center gap-2 px-3.5 py-2 rounded-full text-sm font-medium transition-all duration-200 {{ request()->routeIs('registration') ? 'bg-[#0b5584] text-white shadow-sm' : 'text-[#0b2c5f] hover:bg-sky-50 hover:text-[#0d7a94]' }}">
                        <svg class="w-4 h-4 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z"/><path fill-rule="evenodd" d="M4 5a2 2 0 012-2 3 3 0 003 3h2a3 3 0 003-3 2 2 0 012 2v11a2 2 0 01-2 2H6a2 2 0 01-2-2V5zm3 4a1 1 0 000 2h.01a1 1 0 100-2H7zm3 0a1 1 0 000 2h3a1 1 0 100-2h-3zm-3 4a1 1 0 100 2h.01a1 1 0 100-2H7zm3 0a1 1 0 100 2h3a1 1 0 100-2h-3z" clip-rule="evenodd"/></svg>
                        <span>Pendaftaran</span>
                    </a>

                    <a href="{{ route('articles.index') }}"
                       class="inline-flex items-center gap-2 px-3.5 py-2 rounded-full text-sm font-medium transition-all duration-200 {{ request()->routeIs('articles.*') ? 'bg-[#0b5584] text-white shadow-sm' : 'text-[#0b2c5f] hover:bg-sky-50 hover:text-[#0d7a94]' }}">
                        <svg class="w-4 h-4 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 3a1 1 0 00-1.447-.894L8.763 6H5a3 3 0 000 6h.28l1.771 5.316A1 1 0 008 18h1a1 1 0 001-1v-4.382l6.553 3.276A1 1 0 0018 15V3z" clip-rule="evenodd"/></svg>
                        <span>Informasi</span>
                    </a>

                    <a href="{{ route('contact') }}"
                       class="inline-flex items-center gap-2 px-3.5 py-2 rounded-full text-sm font-medium transition-all duration-200 {{ request()->routeIs('contact') ? 'bg-[#0b5584] text-white shadow-sm' : 'text-[#0b2c5f] hover:bg-sky-50 hover:text-[#0d7a94]' }}">
                        <svg class="w-4 h-4 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"/></svg>
                        <span>Kontak</span>
                    </a>
                </nav>

                {{-- Search + Admin Shortcut + Mobile Menu Button --}}
                <div class="flex items-center gap-2.5">
                    <form action="{{ route('articles.index') }}" method="GET" class="hidden md:flex items-center relative">
                        <input type="search"
                               name="q"
                               value="{{ request('q') }}"
                               placeholder="Cari informasi..."
                               aria-label="Cari informasi"
                               class="w-44 xl:w-52 pl-4 pr-10 py-2 text-sm rounded-full border border-sky-200 bg-sky-50/60 text-[#0b2c5f] placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#0d7a94]/40 focus:border-[#0d7a94] transition">
                        <button type="submit" aria-label="Cari" class="absolute right-3 text-slate-500 hover:text-[#0b5584] transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z"/></svg>
                        </button>
                    </form>

                    @if(auth()->check() && auth()->user()?->is_admin)
                        <a href="{{ route('admin.articles.index') }}"
                           class="hidden sm:inline-flex items-center gap-1.5 px-3.5 py-2 rounded-full bg-[#0d8a9e] text-white text-xs font-semibold shadow-xs hover:bg-[#0b5584] transition">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            <span>Atur Berita</span>
                        </a>
                    @else
                        <a href="{{ route('admin.login') }}"
                           class="hidden sm:inline-flex items-center gap-1.5 px-3.5 py-2 rounded-full border border-sky-200 bg-white text-[#0b2c5f] text-xs font-semibold hover:bg-sky-50 hover:border-[#0b5584]/40 transition">
                            <svg class="w-3.5 h-3.5 text-[#0b5584]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                            <span>Login Admin</span>
                        </a>
                    @endif

                    <button id="mobile-menu-toggle"
                            type="button"
                            aria-expanded="false"
                            aria-controls="mobile-menu"
                            aria-label="Buka menu navigasi"
                            class="lg:hidden inline-flex items-center justify-center p-2.5 rounded-xl border border-sky-200 text-[#0b2c5f] hover:bg-sky-50 transition">
                        <svg id="menu-open-icon" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                        <svg id="menu-close-icon" class="w-5 h-5 hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            </div>

            {{-- Mobile Navigation Drawer --}}
            <div id="mobile-menu" class="hidden lg:hidden pb-4 pt-2 border-t border-sky-100 space-y-2">
                <form action="{{ route('articles.index') }}" method="GET" class="relative mb-3">
                    <input type="search"
                           name="q"
                           value="{{ request('q') }}"
                           placeholder="Cari informasi..."
                           class="w-full pl-4 pr-10 py-2.5 text-sm rounded-xl border border-sky-200 bg-sky-50/70 text-[#0b2c5f] focus:outline-none focus:ring-2 focus:ring-[#0d7a94]/40">
                    <button type="submit" aria-label="Cari" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-500">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z"/></svg>
                    </button>
                </form>

                <div class="grid grid-cols-1 gap-1">
                    <a href="{{ route('home') }}" class="px-4 py-2.5 rounded-xl text-sm font-medium {{ request()->routeIs('home') ? 'bg-[#0b5584] text-white' : 'text-[#0b2c5f] hover:bg-sky-50' }}">Beranda</a>
                    <a href="{{ route('services.index') }}" class="px-4 py-2.5 rounded-xl text-sm font-medium {{ request()->routeIs('services.*') ? 'bg-[#0b5584] text-white' : 'text-[#0b2c5f] hover:bg-sky-50' }}">Layanan KB</a>
                    <a href="{{ route('registration') }}" class="px-4 py-2.5 rounded-xl text-sm font-medium {{ request()->routeIs('registration') ? 'bg-[#0b5584] text-white' : 'text-[#0b2c5f] hover:bg-sky-50' }}">Pendaftaran</a>
                    <a href="{{ route('articles.index') }}" class="px-4 py-2.5 rounded-xl text-sm font-medium {{ request()->routeIs('articles.*') ? 'bg-[#0b5584] text-white' : 'text-[#0b2c5f] hover:bg-sky-50' }}">Informasi</a>
                    <a href="{{ route('contact') }}" class="px-4 py-2.5 rounded-xl text-sm font-medium {{ request()->routeIs('contact') ? 'bg-[#0b5584] text-white' : 'text-[#0b2c5f] hover:bg-sky-50' }}">Kontak</a>
                    @if(auth()->check() && auth()->user()?->is_admin)
                        <a href="{{ route('admin.articles.index') }}" class="px-4 py-2.5 rounded-xl text-sm font-semibold bg-[#0d8a9e] text-white">Dashboard &amp; Atur Berita</a>
                    @else
                        <a href="{{ route('admin.login') }}" class="px-4 py-2.5 rounded-xl text-sm font-semibold border border-sky-200 text-[#0b5584]">Login Admin</a>
                    @endif
                </div>
            </div>
        </div>
    </header>

    {{-- Main Page Content --}}
    <main class="flex-1">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="bg-[#08244b] text-white mt-auto relative overflow-hidden">
        <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-sky-400 via-teal-400 to-sky-400"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-7">
            <div class="flex flex-col md:flex-row items-center justify-between gap-4 text-center md:text-left">
                <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-lg bg-white/10 p-1 flex items-center justify-center">
                        <img src="{{ asset('images/logo-silake-be.png') }}" alt="Logo {{ $siteName }}" class="w-full h-full object-contain">
                    </div>
                    <span class="text-lg font-bold tracking-tight">{{ $siteName }}</span>
                </a>

                <p class="text-sm sm:text-base font-medium italic text-sky-100">
                    "{{ $siteSettings['footer_slogan'] ?? 'Keluarga Berencana, Untuk Tanjab Timur Merata' }}"
                </p>

                <div class="flex items-center gap-3 text-xs text-sky-200/80">
                    <span>&copy; {{ date('Y') }} M.Ichlasul Amal. All Rights Reserved.</span>
                    <span aria-hidden="true">•</span>
                    <a href="{{ route('admin.login') }}" class="hover:text-white underline-offset-2 hover:underline transition">Admin</a>
                </div>
            </div>
        </div>
    </footer>
</body>
</html>
