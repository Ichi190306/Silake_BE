@extends('layouts.app')

@section('title', 'Kontak')
@section('meta_description', 'Hubungi Silake Be di Komplek Perkantoran Bukit Menderang Muara Sabak melalui WhatsApp atau kunjungi kantor kami.')

@section('content')
    <section class="bg-gradient-to-r from-[#0b2c5f] via-[#0b5584] to-[#0d8a9e] text-white py-12 sm:py-14">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <span class="inline-block px-3 py-1 rounded-full bg-white/15 text-sky-100 text-xs font-semibold mb-3">
                Hubungi Kami
            </span>
            <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight">Kontak &amp; Lokasi Kantor</h1>
            <p class="mt-2.5 text-sky-100 max-w-2xl text-sm sm:text-base">
                Informasi alamat kantor, nomor WhatsApp resmi, jam pelayanan, serta kanal media sosial Silake Be.
            </p>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            {{-- Contact Info Cards --}}
            <div class="lg:col-span-5 space-y-4">
                <div class="bg-white rounded-2xl border border-sky-100 shadow-sm p-6 flex items-start gap-4">
                    <div class="w-12 h-12 rounded-2xl bg-sky-50 text-[#0b5584] flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/></svg>
                    </div>
                    <div>
                        <h2 class="text-sm font-bold uppercase tracking-wider text-slate-400">Alamat Kantor</h2>
                        <p class="mt-1 text-base font-semibold text-[#0b2c5f] leading-relaxed">
                            {{ $siteSettings['office_address'] ?? 'Komplek Perkantoran Bukit Menderang Muara Sabak' }}
                        </p>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-sky-100 shadow-sm p-6 flex items-start gap-4">
                    <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"><path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"/></svg>
                    </div>
                    <div class="flex-1">
                        <h2 class="text-sm font-bold uppercase tracking-wider text-slate-400">WhatsApp Resmi</h2>
                        <p class="mt-1 text-base font-semibold text-[#0b2c5f]">
                            {{ $siteSettings['whatsapp_number'] ?? '0812-3456-7890' }}
                        </p>
                        @if($whatsappUrl)
                            <a href="{{ $whatsappUrl }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="mt-3 inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-emerald-600 text-white text-xs sm:text-sm font-semibold hover:bg-emerald-700 transition">
                                <span>Chat via WhatsApp</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                            </a>
                        @endif
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-sky-100 shadow-sm p-6 flex items-start gap-4">
                    <div class="w-12 h-12 rounded-2xl bg-sky-50 text-[#0d8a9e] flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <div>
                        <h2 class="text-sm font-bold uppercase tracking-wider text-slate-400">Jam Pelayanan</h2>
                        <p class="mt-1 text-base font-semibold text-[#0b2c5f]">
                            {{ $siteSettings['service_hours'] ?? 'Senin – Jumat, 08.00 – 16.00 WIB' }}
                        </p>
                        @if(!empty($siteSettings['contact_email']))
                            <p class="mt-1.5 text-sm text-slate-600">Email: {{ $siteSettings['contact_email'] }}</p>
                        @endif
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-sky-100 shadow-sm p-6">
                    <h2 class="text-sm font-bold uppercase tracking-wider text-slate-400 mb-3">Media Sosial Resmi</h2>
                    <div class="flex flex-wrap gap-3">
                        @if(!empty($siteSettings['social_instagram']))
                            <a href="{{ $siteSettings['social_instagram'] }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-pink-50 text-pink-700 font-semibold text-sm hover:bg-pink-600 hover:text-white transition">
                                Instagram
                            </a>
                        @endif
                        @if(!empty($siteSettings['social_tiktok']))
                            <a href="{{ $siteSettings['social_tiktok'] }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-slate-100 text-slate-900 font-semibold text-sm hover:bg-slate-900 hover:text-white transition">
                                TikTok
                            </a>
                        @endif
                        @if(!empty($siteSettings['social_facebook']))
                            <a href="{{ $siteSettings['social_facebook'] }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-blue-50 text-blue-700 font-semibold text-sm hover:bg-blue-600 hover:text-white transition">
                                Facebook
                            </a>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Map Embed --}}
            <div class="lg:col-span-7 bg-white rounded-2xl border border-sky-100 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-sky-100 flex items-center justify-between">
                    <h2 class="text-base font-bold text-[#0b2c5f]">Peta Lokasi Kantor</h2>
                    <span class="text-xs text-slate-500">Muara Sabak, Tanjung Jabung Timur</span>
                </div>
                @if(!empty($siteSettings['map_embed_url']))
                    <div class="aspect-[16/11] w-full bg-sky-50">
                        <iframe src="{{ $siteSettings['map_embed_url'] }}"
                                title="Peta Lokasi Kantor Silake Be"
                                class="w-full h-full border-0"
                                loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade"
                                allowfullscreen></iframe>
                    </div>
                @else
                    <div class="p-12 text-center text-sm text-slate-500">
                        Peta lokasi belum dikonfigurasi.
                    </div>
                @endif
            </div>
        </div>
    </section>
@endsection
