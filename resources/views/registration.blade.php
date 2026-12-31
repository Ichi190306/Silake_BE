@extends('layouts.app')

@section('title', 'Pendaftaran Layanan KB')
@section('meta_description', 'Pendaftaran layanan Keluarga Berencana Kabupaten Tanjung Jabung Timur melalui Google Form resmi.')

@section('content')
    <section class="bg-gradient-to-r from-[#0b2c5f] via-[#0b5584] to-[#0d8a9e] text-white py-12 sm:py-14">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <span class="inline-block px-3 py-1 rounded-full bg-white/15 text-sky-100 text-xs font-semibold mb-3">
                Pendaftaran Online
            </span>
            <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight">Pendaftaran Layanan KB</h1>
            <p class="mt-2.5 text-sky-100 max-w-2xl text-sm sm:text-base">
                Daftarkan diri Anda secara daring melalui tautan Google Form resmi yang dikelola oleh tim Silake Be.
            </p>
        </div>
    </section>

    <section class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="bg-white rounded-3xl border border-sky-100 shadow-lg p-7 sm:p-10">
            @if($googleFormUrl !== '')
                <div class="flex flex-col md:flex-row items-center gap-8">
                    <div class="flex-1 text-center md:text-left">
                        <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 text-xs font-bold">
                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                            Pendaftaran Online Tersedia
                        </span>
                        <h2 class="mt-4 text-2xl sm:text-3xl font-extrabold text-[#0b2c5f]">
                            {{ $siteSettings['registration_banner_title'] ?? 'Pendaftaran Layanan KB' }}
                        </h2>
                        <p class="mt-3 text-slate-600 text-sm sm:text-base leading-relaxed">
                            {{ $siteSettings['registration_banner_description'] ?? 'Mudah, cepat, dan praktis! Daftarkan diri Anda melalui Google Form dengan klik tombol di bawah ini.' }}
                        </p>

                        <div class="mt-6 flex flex-wrap items-center justify-center md:justify-start gap-3">
                            <a href="{{ $googleFormUrl }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="inline-flex items-center gap-3 px-7 py-4 rounded-2xl bg-gradient-to-r from-[#0b5584] to-[#0d8a9e] text-white font-bold text-sm sm:text-base shadow-lg hover:shadow-xl hover:-translate-y-0.5 transition-all duration-200">
                                <span>Buka Google Form</span>
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                            </a>
                            <a href="{{ route('services.index') }}"
                               class="inline-flex items-center px-5 py-4 rounded-2xl border border-sky-200 text-[#0b2c5f] font-semibold text-sm hover:bg-sky-50 transition">
                                Lihat Jenis Layanan
                            </a>
                        </div>
                    </div>

                    <div class="w-44 h-44 rounded-3xl bg-sky-50 border border-sky-100 flex items-center justify-center shrink-0">
                        <svg class="w-28 h-28" viewBox="0 0 160 160" fill="none" aria-hidden="true">
                            <rect x="34" y="24" width="92" height="114" rx="14" fill="#FFFFFF" stroke="#BAE6FD" stroke-width="3"/>
                            <rect x="58" y="14" width="44" height="18" rx="6" fill="#0B2C5F"/>
                            <path d="M50 56l6 6 12-12" stroke="#0D9488" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"/>
                            <rect x="76" y="54" width="36" height="7" rx="3.5" fill="#CBD5E1"/>
                            <path d="M50 82l6 6 12-12" stroke="#0D9488" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"/>
                            <rect x="76" y="80" width="36" height="7" rx="3.5" fill="#CBD5E1"/>
                            <path d="M50 108l6 6 12-12" stroke="#0D9488" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"/>
                            <rect x="76" y="106" width="30" height="7" rx="3.5" fill="#CBD5E1"/>
                        </svg>
                    </div>
                </div>
            @else
                <div class="text-center py-8">
                    <div class="w-16 h-16 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M5.07 19h13.86c1.54 0 2.5-1.67 1.73-3L13.73 4c-.77-1.33-2.69-1.33-3.46 0L3.34 16c-.77 1.33.19 3 1.73 3z"/></svg>
                    </div>
                    <h2 class="text-xl sm:text-2xl font-bold text-[#0b2c5f]">Pendaftaran Online Belum Tersedia</h2>
                    <p class="mt-2.5 text-sm sm:text-base text-slate-600 max-w-lg mx-auto">
                        Saat ini tautan Google Form pendaftaran belum tersedia. Silakan hubungi kami melalui halaman Kontak atau datang langsung ke kantor pada jam pelayanan.
                    </p>
                    <div class="mt-6 flex justify-center gap-3">
                        <a href="{{ route('contact') }}" class="px-6 py-3 rounded-xl bg-[#0b5584] text-white text-sm font-semibold hover:bg-[#0b2c5f] transition">
                            Hubungi Kami
                        </a>
                        <a href="{{ route('home') }}" class="px-6 py-3 rounded-xl border border-sky-200 text-[#0b2c5f] text-sm font-semibold hover:bg-sky-50 transition">
                            Kembali ke Beranda
                        </a>
                    </div>
                </div>
            @endif

            <div class="mt-10 pt-7 border-t border-sky-100 grid grid-cols-1 sm:grid-cols-3 gap-4 text-center sm:text-left">
                <div class="p-4 rounded-2xl bg-sky-50/70">
                    <p class="text-xs font-bold uppercase tracking-wider text-[#0b5584]">Langkah 1</p>
                    <p class="mt-1 text-sm font-semibold text-[#0b2c5f]">Pilih Layanan KB</p>
                    <p class="mt-1 text-xs text-slate-600">Pelajari jenis layanan pada halaman Layanan KB.</p>
                </div>
                <div class="p-4 rounded-2xl bg-sky-50/70">
                    <p class="text-xs font-bold uppercase tracking-wider text-[#0b5584]">Langkah 2</p>
                    <p class="mt-1 text-sm font-semibold text-[#0b2c5f]">Isi Google Form</p>
                    <p class="mt-1 text-xs text-slate-600">Klik tombol Buka Google Form untuk mengisi data.</p>
                </div>
                <div class="p-4 rounded-2xl bg-sky-50/70">
                    <p class="text-xs font-bold uppercase tracking-wider text-[#0b5584]">Langkah 3</p>
                    <p class="mt-1 text-sm font-semibold text-[#0b2c5f]">Konfirmasi Petugas</p>
                    <p class="mt-1 text-xs text-slate-600">Tim kami akan menindaklanjuti jadwal pelayanan Anda.</p>
                </div>
            </div>
        </div>
    </section>
@endsection
