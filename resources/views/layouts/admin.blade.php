<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') — Silake Be</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#f1f6fb] text-[#0b2c5f] antialiased">
    {{-- Mobile Backdrop --}}
    <div id="admin-sidebar-backdrop" class="hidden fixed inset-0 z-40 bg-slate-900/50 backdrop-blur-xs lg:hidden"></div>

    <div class="min-h-screen flex">
        {{-- Sidebar --}}
        <aside id="admin-sidebar"
               class="fixed inset-y-0 left-0 z-50 w-68 -translate-x-full lg:translate-x-0 lg:static bg-gradient-to-b from-[#071e3d] via-[#0b2c5f] to-[#0a3868] text-white shrink-0 flex flex-col transition-transform duration-200 ease-out shadow-xl lg:shadow-none">
            <div class="p-5 border-b border-white/10 flex items-center gap-3">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 group">
                    <div class="w-10 h-10 rounded-xl bg-white/10 border border-white/15 p-1 flex items-center justify-center shadow-xs group-hover:scale-105 transition-transform">
                        <img src="{{ asset('images/logo-silake-be.png') }}" alt="Logo Silake Be" class="w-full h-full object-contain">
                    </div>
                    <div>
                        <span class="block font-bold text-base tracking-tight leading-tight">Silake Be</span>
                        <span class="block text-[11px] text-sky-200/75 font-medium">Panel Administrator</span>
                    </div>
                </a>
            </div>

            <div class="px-4 pt-5 pb-2">
                <p class="px-3 text-[10px] font-bold uppercase tracking-widest text-sky-300/60">Menu Utama</p>
            </div>

            <nav class="px-3.5 space-y-1.5 flex-1">
                <a href="{{ route('admin.dashboard') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition-all duration-150 {{ request()->routeIs('admin.dashboard') ? 'bg-gradient-to-r from-[#0d8a9e] to-[#0b6b88] text-white shadow-md shadow-sky-950/30' : 'text-sky-100/85 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    <span>Dashboard</span>
                </a>

                <a href="{{ route('admin.articles.index') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition-all duration-150 {{ request()->routeIs('admin.articles.*') ? 'bg-gradient-to-r from-[#0d8a9e] to-[#0b6b88] text-white shadow-md shadow-sky-950/30' : 'text-sky-100/85 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                    <span>Berita &amp; Informasi</span>
                </a>

                <a href="{{ route('admin.services.index') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition-all duration-150 {{ request()->routeIs('admin.services.*') ? 'bg-gradient-to-r from-[#0d8a9e] to-[#0b6b88] text-white shadow-md shadow-sky-950/30' : 'text-sky-100/85 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                    <span>Layanan KB</span>
                </a>

                <a href="{{ route('admin.settings.edit') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition-all duration-150 {{ request()->routeIs('admin.settings.*') ? 'bg-gradient-to-r from-[#0d8a9e] to-[#0b6b88] text-white shadow-md shadow-sky-950/30' : 'text-sky-100/85 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    <span>Pengaturan Website</span>
                </a>
            </nav>

            <div class="p-4 border-t border-white/10 space-y-2.5">
                <a href="{{ route('home') }}" target="_blank"
                   class="flex items-center justify-center gap-2 w-full px-4 py-2.5 rounded-xl bg-white/10 text-sky-100 text-xs font-semibold hover:bg-white/20 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                    <span>Lihat Website Publik</span>
                </a>
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                            class="flex items-center justify-center gap-2 w-full px-4 py-2.5 rounded-xl bg-rose-500/20 text-rose-100 text-xs font-semibold hover:bg-rose-500/35 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                        <span>Keluar (Logout)</span>
                    </button>
                </form>
            </div>
        </aside>

        {{-- Main Content --}}
        <div class="flex-1 flex flex-col min-w-0">
            <header class="sticky top-0 z-30 bg-white/90 backdrop-blur-md border-b border-sky-100 px-4 sm:px-6 lg:px-8 py-3.5 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3 min-w-0">
                    <button id="admin-sidebar-toggle" type="button" aria-label="Buka sidebar"
                            class="lg:hidden p-2 rounded-xl border border-sky-200 text-[#0b2c5f] hover:bg-sky-50 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>
                    <div class="min-w-0">
                        <h1 class="text-lg sm:text-xl font-bold text-[#0b2c5f] truncate">@yield('page_title', 'Dashboard')</h1>
                    </div>
                </div>

                <div class="flex items-center gap-3 shrink-0">
                    <div class="hidden sm:flex items-center gap-2.5 pl-3 pr-4 py-1.5 rounded-full bg-sky-50/80 border border-sky-100">
                        <span class="w-7 h-7 rounded-full bg-gradient-to-br from-[#0b5584] to-[#0d8a9e] text-white text-xs font-bold flex items-center justify-center">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </span>
                        <span class="text-xs font-semibold text-[#0b2c5f]">{{ auth()->user()->name }}</span>
                    </div>
                </div>
            </header>

            <main class="p-4 sm:p-6 lg:p-8 flex-1 max-w-7xl w-full mx-auto">
                @if(session('status'))
                    <div class="mb-6 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium flex items-center gap-3 shadow-xs">
                        <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>{{ session('status') }}</span>
                    </div>
                @endif

                @if($errors->any())
                    <div class="mb-6 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-sm shadow-xs">
                        <p class="font-bold mb-1">Terdapat kesalahan input:</p>
                        <ul class="list-disc list-inside space-y-0.5">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
