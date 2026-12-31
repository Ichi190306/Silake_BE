@extends('layouts.admin')

@section('title', 'Pengaturan Website')
@section('page_title', 'Pengaturan Website & Informasi Publik')

@section('content')
    <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6 max-w-4xl">
        @csrf
        @method('PUT')

        {{-- Identitas & Footer --}}
        <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-6 space-y-4">
            <h2 class="text-base font-bold text-[#0b2c5f] border-b border-slate-100 pb-3">Identitas Website &amp; Footer</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="site_name" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Nama Website *</label>
                    <input type="text" id="site_name" name="site_name" value="{{ old('site_name', $settings['site_name'] ?? 'Silake Be') }}" required
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm">
                </div>
                <div>
                    <label for="site_subtitle" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Subtema Website *</label>
                    <input type="text" id="site_subtitle" name="site_subtitle" value="{{ old('site_subtitle', $settings['site_subtitle'] ?? '') }}" required
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm">
                </div>
            </div>
            <div>
                <label for="footer_slogan" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Slogan Footer *</label>
                <input type="text" id="footer_slogan" name="footer_slogan" value="{{ old('footer_slogan', $settings['footer_slogan'] ?? '') }}" required
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm">
            </div>
        </div>

        {{-- Hero Homepage --}}
        <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-6 space-y-4">
            <h2 class="text-base font-bold text-[#0b2c5f] border-b border-slate-100 pb-3">Hero &amp; Gambar Utama Homepage</h2>
            <div>
                <label for="hero_title" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Judul Utama Hero *</label>
                <input type="text" id="hero_title" name="hero_title" value="{{ old('hero_title', $settings['hero_title'] ?? '') }}" required
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm">
            </div>
            <div>
                <label for="hero_description" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Deskripsi Singkat Hero *</label>
                <textarea id="hero_description" name="hero_description" rows="2" required
                          class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm">{{ old('hero_description', $settings['hero_description'] ?? '') }}</textarea>
            </div>
            <div>
                <label for="hero_badge_text" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Teks Lencana Hero</label>
                <input type="text" id="hero_badge_text" name="hero_badge_text" value="{{ old('hero_badge_text', $settings['hero_badge_text'] ?? '') }}"
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm">
            </div>
            <div>
                <label for="hero_image" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Gambar Background Hero (Default: Jembatan Muara Sabak)</label>
                <input type="file" id="hero_image" name="hero_image" accept="image/*"
                       class="block w-full text-sm text-slate-600 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-sky-50 file:text-[#0b5584]">
                <div class="mt-3 flex flex-wrap items-center gap-4">
                    <img src="{{ \App\Models\Setting::imageUrl('hero_image', 'images/jembatan-muara-sabak.jpg') }}" alt="Hero Preview" class="w-40 h-24 object-cover rounded-xl border border-slate-200">
                    <label class="inline-flex items-center gap-2 text-xs text-slate-600 cursor-pointer">
                        <input type="checkbox" name="reset_hero_image" value="1" class="rounded border-slate-300 text-[#0b5584]">
                        <span>Kembalikan ke foto default Jembatan Muara Sabak</span>
                    </label>
                </div>
            </div>
        </div>

        {{-- Pendaftaran & Banner Google Form --}}
        <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-6 space-y-4">
            <h2 class="text-base font-bold text-[#0b2c5f] border-b border-slate-100 pb-3">Pendaftaran &amp; Banner Layanan KB</h2>
            <div>
                <label for="google_form_url" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Link Google Form Pendaftaran</label>
                <input type="url" id="google_form_url" name="google_form_url" value="{{ old('google_form_url', $settings['google_form_url'] ?? '') }}"
                       placeholder="https://docs.google.com/forms/..."
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm">
                <p class="mt-1 text-xs text-slate-500">Kosongkan kolom ini jika pendaftaran online sedang ditutup atau belum tersedia.</p>
            </div>
            <div>
                <label for="registration_banner_title" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Judul Banner Pendaftaran *</label>
                <input type="text" id="registration_banner_title" name="registration_banner_title" value="{{ old('registration_banner_title', $settings['registration_banner_title'] ?? '') }}" required
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm">
            </div>
            <div>
                <label for="registration_banner_description" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Deskripsi Banner Pendaftaran *</label>
                <textarea id="registration_banner_description" name="registration_banner_description" rows="2" required
                          class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm">{{ old('registration_banner_description', $settings['registration_banner_description'] ?? '') }}</textarea>
            </div>
            <div>
                <label for="registration_banner_image" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Gambar Ilustrasi Banner Pendaftaran (Opsional)</label>
                <input type="file" id="registration_banner_image" name="registration_banner_image" accept="image/*"
                       class="block w-full text-sm text-slate-600 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-sky-50 file:text-[#0b5584]">
                @if(!empty($settings['registration_banner_image']))
                    <div class="mt-3 flex items-center gap-4">
                        <img src="{{ \App\Models\Setting::imageUrl('registration_banner_image') }}" alt="Banner Preview" class="w-28 h-20 object-cover rounded-xl border border-slate-200">
                        <label class="inline-flex items-center gap-2 text-xs text-red-600 cursor-pointer">
                            <input type="checkbox" name="remove_registration_banner_image" value="1" class="rounded border-slate-300 text-red-600">
                            <span>Hapus gambar banner (gunakan ilustrasi bawaan)</span>
                        </label>
                    </div>
                @endif
            </div>
        </div>

        {{-- Kontak & Lokasi --}}
        <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-6 space-y-4">
            <h2 class="text-base font-bold text-[#0b2c5f] border-b border-slate-100 pb-3">Kontak, Jam Pelayanan &amp; Peta</h2>
            <div>
                <label for="office_address" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Alamat Kantor *</label>
                <textarea id="office_address" name="office_address" rows="2" required
                          class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm">{{ old('office_address', $settings['office_address'] ?? '') }}</textarea>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="whatsapp_number" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Nomor WhatsApp *</label>
                    <input type="text" id="whatsapp_number" name="whatsapp_number" value="{{ old('whatsapp_number', $settings['whatsapp_number'] ?? '') }}" required
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm">
                </div>
                <div>
                    <label for="service_hours" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Jam Pelayanan *</label>
                    <input type="text" id="service_hours" name="service_hours" value="{{ old('service_hours', $settings['service_hours'] ?? '') }}" required
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm">
                </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="contact_email" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Email Kontak</label>
                    <input type="email" id="contact_email" name="contact_email" value="{{ old('contact_email', $settings['contact_email'] ?? '') }}"
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm">
                </div>
                <div>
                    <label for="map_embed_url" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">URL Embed Peta Google Maps</label>
                    <input type="url" id="map_embed_url" name="map_embed_url" value="{{ old('map_embed_url', $settings['map_embed_url'] ?? '') }}"
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm">
                </div>
            </div>
        </div>

        {{-- Media Sosial --}}
        <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-6 space-y-4">
            <h2 class="text-base font-bold text-[#0b2c5f] border-b border-slate-100 pb-3">Media Sosial Resmi</h2>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label for="social_instagram" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Instagram</label>
                    <input type="url" id="social_instagram" name="social_instagram" value="{{ old('social_instagram', $settings['social_instagram'] ?? '') }}"
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm">
                </div>
                <div>
                    <label for="social_tiktok" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">TikTok</label>
                    <input type="url" id="social_tiktok" name="social_tiktok" value="{{ old('social_tiktok', $settings['social_tiktok'] ?? '') }}"
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm">
                </div>
                <div>
                    <label for="social_facebook" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Facebook</label>
                    <input type="url" id="social_facebook" name="social_facebook" value="{{ old('social_facebook', $settings['social_facebook'] ?? '') }}"
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm">
                </div>
            </div>
        </div>

        <div class="flex justify-end">
            <button type="submit" class="px-7 py-3 rounded-xl bg-gradient-to-r from-[#0b5584] to-[#0d8a9e] text-white font-bold text-sm shadow-md hover:shadow-lg transition">
                Simpan Semua Pengaturan
            </button>
        </div>
    </form>
@endsection
