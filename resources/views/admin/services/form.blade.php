@extends('layouts.admin')

@section('title', $service->exists ? 'Edit Layanan KB' : 'Tambah Layanan KB')
@section('page_title', $service->exists ? 'Edit Layanan KB' : 'Tambah Layanan KB')

@section('content')
    <div class="max-w-3xl bg-white rounded-2xl border border-slate-200 shadow-xs p-6 sm:p-8">
        <form action="{{ $service->exists ? route('admin.services.update', $service) : route('admin.services.store') }}"
              method="POST"
              enctype="multipart/form-data"
              class="space-y-5">
            @csrf
            @if($service->exists)
                @method('PUT')
            @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="name" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Nama Layanan *</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $service->name) }}" required
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-[#0d7a94]/40">
                </div>

                <div>
                    <label for="category" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Kategori</label>
                    <input type="text" id="category" name="category" value="{{ old('category', $service->category) }}" placeholder="Contoh: Metode Jangka Panjang"
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-[#0d7a94]/40">
                </div>
            </div>

            <div>
                <label for="short_description" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Ringkasan Singkat *</label>
                <textarea id="short_description" name="short_description" rows="2" required
                          class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-[#0d7a94]/40">{{ old('short_description', $service->short_description) }}</textarea>
            </div>

            <div>
                <label for="description" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Penjelasan Lengkap *</label>
                <textarea id="description" name="description" rows="6" required
                          class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-[#0d7a94]/40">{{ old('description', $service->description) }}</textarea>
            </div>

            <div>
                <label for="requirements" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Persyaratan (Opsional)</label>
                <textarea id="requirements" name="requirements" rows="3"
                          class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-[#0d7a94]/40">{{ old('requirements', $service->requirements) }}</textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="sort_order" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Urutan Tampil</label>
                    <input type="number" id="sort_order" name="sort_order" min="0" value="{{ old('sort_order', $service->sort_order ?? 0) }}"
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-[#0d7a94]/40">
                </div>

                <div class="flex items-center pt-6">
                    <label class="inline-flex items-center gap-2.5 cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $service->exists ? $service->is_active : true))
                               class="rounded border-slate-300 text-[#0b5584] focus:ring-[#0d7a94]">
                        <span class="text-sm font-semibold text-[#0b2c5f]">Tampilkan Layanan (Aktif)</span>
                    </label>
                </div>
            </div>

            <div>
                <label for="image" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Gambar / Ilustrasi Layanan (JPG/PNG/WebP, maks 2MB)</label>
                <input type="file" id="image" name="image" accept="image/*" data-preview-target="service-image-preview"
                       class="block w-full text-sm text-slate-600 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-sky-50 file:text-[#0b5584] hover:file:bg-sky-100">

                <div class="mt-3 flex items-center gap-4">
                    <img id="service-image-preview"
                         src="{{ $service->image_url ?? '' }}"
                         alt="Preview gambar layanan"
                         class="w-32 h-22 object-cover rounded-xl border border-slate-200 {{ $service->image_url ? '' : 'hidden' }}">
                    @if($service->image_url)
                        <label class="inline-flex items-center gap-2 text-xs text-red-600 cursor-pointer">
                            <input type="checkbox" name="remove_image" value="1" class="rounded border-slate-300 text-red-600">
                            <span>Hapus gambar saat ini</span>
                        </label>
                    @endif
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                <a href="{{ route('admin.services.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-300 text-sm font-semibold text-slate-600 hover:bg-slate-50 transition">Batal</a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#0d8a9e] text-white text-sm font-semibold hover:bg-[#0b5584] transition">
                    {{ $service->exists ? 'Simpan Perubahan' : 'Simpan Layanan' }}
                </button>
            </div>
        </form>
    </div>
@endsection
