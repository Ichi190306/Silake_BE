@extends('layouts.app')

@section('title', 'Beranda')
@section('meta_description', $siteSettings['hero_description'] ?? 'Bersama Silake Be, wujudkan keluarga sehat, sejahtera dan berkualitas.')

@section('content')
    @php
        $heroImage = \App\Models\Setting::imageUrl('hero_image', 'images/jembatan-muara-sabak.jpg');
        $googleFormUrl = trim((string) ($siteSettings['google_form_url'] ?? ''));
        $rawWhatsapp = $siteSettings['whatsapp_number'] ?? '0812-3456-7890';
        $waDigits = preg_replace('/\D+/', '', $rawWhatsapp) ?? '';
        if (str_starts_with($waDigits, '0')) {
            $waDigits = '62'.substr($waDigits, 1);
        }
        $waLink = $waDigits !== '' ? 'https://wa.me/'.$waDigits : null;
        $regBannerImage = \App\Models\Setting::imageUrl('registration_banner_image');
    @endphp

    {{-- HERO SECTION with Jembatan Muara Sabak --}}
    <section class="relative overflow-hidden bg-[#0a3668]">
        <div class="relative min-h-[430px] sm:min-h-[480px] lg:min-h-[520px] flex items-center">
            <img src="{{ $heroImage }}"
                 alt="Jembatan Muara Sabak Tanjung Jabung Timur"
                 class="absolute inset-0 w-full h-full object-cover object-center">

            {{-- Soft readable gradient overlay keeping Jembatan Muara Sabak clearly visible --}}
            <div class="absolute inset-0 bg-gradient-to-r from-[#eef7fd]/95 via-[#eef7fd]/75 to-transparent sm:via-[#eef7fd]/60"></div>
            <div class="absolute inset-x-0 bottom-0 h-24 bg-gradient-to-t from-[#0b4f82]/55 to-transparent"></div>

            <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full py-12 sm:py-16 pb-24 sm:pb-28">
                <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-6">
                    <div class="max-w-xl">
                        <h1 class="text-3xl sm:text-4xl lg:text-[2.85rem] font-extrabold text-[#0b2c5f] leading-[1.15] tracking-tight">
                            {{ $siteSettings['hero_title'] ?? 'Keluarga Sehat, Masa Depan Lebih Terencana.' }}
                        </h1>
                        <p class="mt-4 text-base sm:text-lg text-[#173f73] font-medium leading-relaxed max-w-lg">
                            {{ $siteSettings['hero_description'] ?? 'Bersama Silake Be, wujudkan keluarga sehat, sejahtera dan berkualitas.' }}
                        </p>
                        <div class="mt-7 flex flex-wrap items-center gap-3">
                            <a href="{{ route('registration') }}"
                               class="inline-flex items-center gap-2.5 px-6 py-3.5 rounded-full bg-gradient-to-r from-[#0b5584] to-[#0d8a9e] text-white font-semibold text-sm sm:text-base shadow-lg shadow-[#0b5584]/25 hover:shadow-xl hover:-translate-y-0.5 transition-all duration-200">
                                <span>Daftar Layanan KB</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                            </a>
                            <a href="{{ route('services.index') }}"
                               class="inline-flex items-center gap-2 px-5 py-3.5 rounded-full bg-white/90 text-[#0b2c5f] font-semibold text-sm sm:text-base border border-sky-200 shadow-sm hover:bg-white transition-all duration-200">
                                <span>Lihat Layanan</span>
                            </a>
                        </div>
                    </div>

                    @if(!empty($siteSettings['hero_badge_text']))
                        <div class="hidden sm:inline-flex self-end lg:self-start items-center px-4 py-2 rounded-2xl bg-white/80 backdrop-blur-sm border border-sky-100 shadow-sm">
                            <span class="text-sm font-bold text-[#0b2c5f] tracking-wide">
                                {{ $siteSettings['hero_badge_text'] }}
                            </span>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    {{-- 4 SHORTCUT CARDS --}}
    <section class="relative z-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-14 sm:-mt-16 silake-reveal">
        <div class="bg-white rounded-2xl shadow-xl shadow-sky-900/10 border border-sky-100 overflow-hidden">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 divide-y sm:divide-y-0 sm:divide-x divide-sky-100">
                <a href="{{ route('services.index') }}" class="group p-6 flex flex-col items-center text-center hover:bg-sky-50/70 transition-colors duration-200">
                    <div class="w-12 h-12 rounded-2xl bg-sky-100/80 text-[#0b5584] flex items-center justify-center mb-3 group-hover:scale-110 group-hover:bg-[#0b5584] group-hover:text-white transition-all duration-200">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"><path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3zM4.75 12.094A5.973 5.973 0 004 15v3H1v-3a3 3 0 013.75-2.906z"/></svg>
                    </div>
                    <h2 class="text-base font-bold text-[#0b2c5f]">Layanan KB</h2>
                    <p class="mt-1 text-xs sm:text-sm text-slate-600">Informasi lengkap jenis layanan KB</p>
                </a>

                <a href="{{ route('registration') }}" class="group p-6 flex flex-col items-center text-center hover:bg-sky-50/70 transition-colors duration-200">
                    <div class="w-12 h-12 rounded-2xl bg-teal-50 text-[#0d8a9e] flex items-center justify-center mb-3 group-hover:scale-110 group-hover:bg-[#0d8a9e] group-hover:text-white transition-all duration-200">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </div>
                    <h2 class="text-base font-bold text-[#0b2c5f]">Pendaftaran</h2>
                    <p class="mt-1 text-xs sm:text-sm text-slate-600">Daftar layanan KB melalui Google Form</p>
                </a>

                <a href="{{ route('articles.index') }}" class="group p-6 flex flex-col items-center text-center hover:bg-sky-50/70 transition-colors duration-200">
                    <div class="w-12 h-12 rounded-2xl bg-sky-100/80 text-[#0b5584] flex items-center justify-center mb-3 group-hover:scale-110 group-hover:bg-[#0b5584] group-hover:text-white transition-all duration-200">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 3a1 1 0 00-1.447-.894L8.763 6H5a3 3 0 000 6h.28l1.771 5.316A1 1 0 008 18h1a1 1 0 001-1v-4.382l6.553 3.276A1 1 0 0018 15V3z" clip-rule="evenodd"/></svg>
                    </div>
                    <h2 class="text-base font-bold text-[#0b2c5f]">Informasi</h2>
                    <p class="mt-1 text-xs sm:text-sm text-slate-600">Berita, kegiatan, dan pengumuman</p>
                </a>

                <a href="{{ route('contact') }}" class="group p-6 flex flex-col items-center text-center hover:bg-sky-50/70 transition-colors duration-200">
                    <div class="w-12 h-12 rounded-2xl bg-teal-50 text-[#0d8a9e] flex items-center justify-center mb-3 group-hover:scale-110 group-hover:bg-[#0d8a9e] group-hover:text-white transition-all duration-200">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"><path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"/></svg>
                    </div>
                    <h2 class="text-base font-bold text-[#0b2c5f]">Kontak</h2>
                    <p class="mt-1 text-xs sm:text-sm text-slate-600">Hubungi kami untuk informasi lebih lanjut</p>
                </a>
            </div>
        </div>
    </section>

    {{-- BERITA TERBARU & BANNER PENDAFTARAN --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-12 silake-reveal">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-7 items-stretch">
            {{-- Left: Berita & Informasi Terbaru --}}
            <div class="lg:col-span-6 flex flex-col">
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center gap-2.5">
                        <span class="w-9 h-9 rounded-xl bg-sky-100 text-[#0b5584] flex items-center justify-center">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 3a1 1 0 00-1.447-.894L8.763 6H5a3 3 0 000 6h.28l1.771 5.316A1 1 0 008 18h1a1 1 0 001-1v-4.382l6.553 3.276A1 1 0 0018 15V3z" clip-rule="evenodd"/></svg>
                        </span>
                        <h2 class="text-xl font-bold text-[#0b2c5f]">Berita &amp; Informasi Terbaru</h2>
                    </div>
                    <div class="flex items-center gap-3">
                        @if(auth()->check() && auth()->user()?->is_admin)
                            <a href="{{ route('admin.articles.index') }}" class="text-xs font-semibold px-3 py-1 rounded-full bg-sky-100 text-[#0b5584] hover:bg-sky-200 transition">
                                Atur Berita
                            </a>
                        @endif
                        <a href="{{ route('articles.index') }}" class="inline-flex items-center gap-1 text-sm font-semibold text-[#0b5584] hover:text-[#0d8a9e] transition">
                            <span>Lihat Semua</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                        </a>
                    </div>
                </div>

                <div class="space-y-3.5 flex-1">
                    @forelse($latestArticles as $article)
                        <a href="{{ route('articles.show', $article->slug) }}"
                           class="group flex items-center gap-4 p-3 rounded-2xl bg-white border border-sky-100 shadow-xs hover:shadow-md hover:border-sky-200 transition-all duration-200">
                            <div class="w-28 h-20 sm:w-32 sm:h-22 rounded-xl overflow-hidden shrink-0 bg-gradient-to-br from-sky-100 to-teal-50 flex items-center justify-center">
                                @if($article->thumbnail_url)
                                    <img src="{{ $article->thumbnail_url }}"
                                         alt="{{ $article->title }}"
                                         loading="lazy"
                                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                @else
                                    <svg class="w-9 h-9 text-[#0b5584]/50" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                                @endif
                            </div>
                            <div class="min-w-0 flex-1">
                                <h3 class="text-sm sm:text-base font-bold text-[#0b2c5f] group-hover:text-[#0d7a94] transition-colors line-clamp-2">
                                    {{ $article->title }}
                                </h3>
                                <div class="mt-1.5 flex items-center gap-1.5 text-xs text-slate-500">
                                    <svg class="w-3.5 h-3.5 text-[#0d8a9e]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    <span>{{ $article->published_at?->translatedFormat('d F Y') }}</span>
                                </div>
                            </div>
                        </a>
                    @empty
                        <div class="p-8 rounded-2xl bg-white border border-sky-100 text-center text-sm text-slate-500">
                            Belum ada berita atau informasi terbaru saat ini.
                        </div>
                    @endforelse
                </div>
            </div>

            {{-- Right: Banner Pendaftaran Layanan KB --}}
            <div class="lg:col-span-6 flex">
                <div class="w-full rounded-3xl bg-gradient-to-br from-[#0a3c70] via-[#0d608e] to-[#0d8fa3] text-white p-7 sm:p-9 shadow-xl shadow-sky-900/15 relative overflow-hidden flex items-center">
                    <div class="absolute -right-12 -bottom-12 w-56 h-56 rounded-full bg-white/10 pointer-events-none"></div>
                    <div class="absolute right-20 -top-10 w-32 h-32 rounded-full bg-teal-300/10 pointer-events-none"></div>

                    <div class="relative z-10 grid grid-cols-1 sm:grid-cols-12 gap-6 items-center w-full">
                        <div class="sm:col-span-7">
                            <span class="inline-block px-3 py-1 rounded-full bg-white/15 text-sky-100 text-xs font-semibold tracking-wide mb-3">
                                Layanan Daring
                            </span>
                            <h2 class="text-2xl sm:text-3xl font-extrabold leading-tight">
                                {{ $siteSettings['registration_banner_title'] ?? 'Pendaftaran Layanan KB' }}
                            </h2>
                            <p class="mt-3 text-sm sm:text-base text-sky-100 leading-relaxed">
                                {{ $siteSettings['registration_banner_description'] ?? 'Mudah, cepat, dan praktis! Daftarkan diri Anda melalui Google Form dengan klik tombol di bawah ini.' }}
                            </p>

                            <div class="mt-6">
                                @if($googleFormUrl !== '')
                                    <a href="{{ $googleFormUrl }}"
                                       target="_blank"
                                       rel="noopener noreferrer"
                                       class="inline-flex items-center gap-3 px-6 py-3.5 rounded-2xl bg-white text-[#0b2c5f] font-bold text-sm sm:text-base shadow-lg hover:bg-sky-50 hover:-translate-y-0.5 transition-all duration-200">
                                        <span class="w-6 h-6 rounded-md bg-violet-600 text-white flex items-center justify-center text-xs font-bold">
                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M5 4a2 2 0 012-2h6a2 2 0 012 2v12a2 2 0 01-2 2H7a2 2 0 01-2-2V4zm3 3a1 1 0 000 2h4a1 1 0 100-2H8zm0 4a1 1 0 100 2h4a1 1 0 100-2H8z"/></svg>
                                        </span>
                                        <span>Buka Google Form</span>
                                        <svg class="w-4 h-4 text-[#0b5584]" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                    </a>
                                @else
                                    <a href="{{ route('registration') }}"
                                       class="inline-flex items-center gap-2 px-6 py-3.5 rounded-2xl bg-white/90 text-[#0b2c5f] font-bold text-sm shadow-lg hover:bg-white transition">
                                        <span>Cek Status Pendaftaran</span>
                                    </a>
                                @endif
                            </div>
                        </div>

                        <div class="sm:col-span-5 flex justify-center">
                            @if($regBannerImage)
                                <img src="{{ $regBannerImage }}"
                                     alt="Ilustrasi Pendaftaran Layanan KB"
                                     class="max-h-44 w-auto rounded-2xl object-contain drop-shadow-lg">
                            @else
                                <svg class="w-36 h-36 sm:w-44 sm:h-44 drop-shadow-xl" viewBox="0 0 160 160" fill="none" aria-hidden="true">
                                    <g transform="rotate(10 80 80)">
                                        <rect x="34" y="24" width="92" height="114" rx="14" fill="#FFFFFF"/>
                                        <rect x="58" y="14" width="44" height="18" rx="6" fill="#0B2C5F"/>
                                        <circle cx="80" cy="23" r="3.5" fill="#38BDF8"/>
                                        <path d="M50 56l6 6 12-12" stroke="#0D9488" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"/>
                                        <rect x="76" y="54" width="36" height="7" rx="3.5" fill="#CBD5E1"/>
                                        <path d="M50 82l6 6 12-12" stroke="#0D9488" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"/>
                                        <rect x="76" y="80" width="36" height="7" rx="3.5" fill="#CBD5E1"/>
                                        <path d="M50 108l6 6 12-12" stroke="#0D9488" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"/>
                                        <rect x="76" y="106" width="30" height="7" rx="3.5" fill="#CBD5E1"/>
                                    </g>
                                    <path d="M134 26c-4.5-4.5-11.5-2-12.5 3.5C120.5 24 113.5 21.5 109 26c-4.5 4.5-2 12 12.5 20.5C136 38 138.5 30.5 134 26z" fill="none" stroke="#BAE6FD" stroke-width="3"/>
                                </svg>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- OFFICE INFO & SOCIAL BAR --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-12 silake-reveal">
        <div class="bg-white rounded-2xl border border-sky-100 shadow-sm p-5 sm:p-6">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 lg:divide-x divide-sky-100">
                <div class="flex items-start gap-3">
                    <span class="w-10 h-10 rounded-xl bg-sky-50 text-[#0b5584] flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/></svg>
                    </span>
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Alamat Kantor</p>
                        <p class="mt-0.5 text-sm font-semibold text-[#0b2c5f]">
                            {{ $siteSettings['office_address'] ?? 'Komplek Perkantoran Bukit Menderang Muara Sabak' }}
                        </p>
                    </div>
                </div>

                <div class="flex items-start gap-3 lg:pl-5">
                    <span class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"/></svg>
                    </span>
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-400">WhatsApp</p>
                        @if($waLink)
                            <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer" class="mt-0.5 inline-block text-sm font-semibold text-[#0b2c5f] hover:text-emerald-600 transition">
                                {{ $rawWhatsapp }}
                            </a>
                        @else
                            <p class="mt-0.5 text-sm font-semibold text-[#0b2c5f]">{{ $rawWhatsapp }}</p>
                        @endif
                    </div>
                </div>

                <div class="flex items-start gap-3 lg:pl-5">
                    <span class="w-10 h-10 rounded-xl bg-sky-50 text-[#0d8a9e] flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </span>
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Jam Pelayanan</p>
                        <p class="mt-0.5 text-sm font-semibold text-[#0b2c5f]">
                            {{ $siteSettings['service_hours'] ?? 'Senin – Jumat, 08.00 – 16.00 WIB' }}
                        </p>
                    </div>
                </div>

                <div class="flex items-center justify-between lg:justify-start gap-3 lg:pl-5">
                    <span class="text-sm font-bold text-[#0b2c5f]">Ikuti Kami</span>
                    <div class="flex items-center gap-2">
                        @if(!empty($siteSettings['social_instagram']))
                            <a href="{{ $siteSettings['social_instagram'] }}" target="_blank" rel="noopener noreferrer" aria-label="Instagram" class="w-9 h-9 rounded-full bg-gradient-to-tr from-amber-500 via-pink-500 to-purple-600 text-white flex items-center justify-center hover:scale-110 transition-transform">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M7.75 2h8.5A5.75 5.75 0 0122 7.75v8.5A5.75 5.75 0 0116.25 22h-8.5A5.75 5.75 0 012 16.25v-8.5A5.75 5.75 0 017.75 2zm0 2A3.75 3.75 0 004 7.75v8.5A3.75 3.75 0 007.75 20h8.5A3.75 3.75 0 0020 16.25v-8.5A3.75 3.75 0 0016.25 4h-8.5zm8.75 1.5a1.25 1.25 0 110 2.5 1.25 1.25 0 010-2.5zM12 7a5 5 0 110 10 5 5 0 010-10zm0 2a3 3 0 100 6 3 3 0 000-6z"/></svg>
                            </a>
                        @endif
                        @if(!empty($siteSettings['social_tiktok']))
                            <a href="{{ $siteSettings['social_tiktok'] }}" target="_blank" rel="noopener noreferrer" aria-label="TikTok" class="w-9 h-9 rounded-full bg-slate-900 text-white flex items-center justify-center hover:scale-110 transition-transform">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M19.59 6.69a4.83 4.83 0 01-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 01-5.2 1.74 2.89 2.89 0 012.31-4.64 2.93 2.93 0 01.88.13V9.4a6.84 6.84 0 00-1-.05A6.33 6.33 0 005 20.1a6.34 6.34 0 0010.86-4.43v-7a8.16 8.16 0 004.77 1.52v-3.4a4.85 4.85 0 01-1-.1z"/></svg>
                            </a>
                        @endif
                        @if(!empty($siteSettings['social_facebook']))
                            <a href="{{ $siteSettings['social_facebook'] }}" target="_blank" rel="noopener noreferrer" aria-label="Facebook" class="w-9 h-9 rounded-full bg-blue-600 text-white flex items-center justify-center hover:scale-110 transition-transform">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z"/></svg>
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
