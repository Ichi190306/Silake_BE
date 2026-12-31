@extends('layouts.admin')

@section('title', $article->exists ? 'Edit Berita' : 'Tambah Berita')
@section('page_title', $article->exists ? 'Edit Berita' : 'Tambah Berita Baru')

@section('content')
    <div class="max-w-3xl bg-white rounded-2xl border border-slate-200 shadow-xs p-6 sm:p-8">
        <form action="{{ $article->exists ? route('admin.articles.update', $article) : route('admin.articles.store') }}"
              method="POST"
              enctype="multipart/form-data"
              class="space-y-5">
            @csrf
            @if($article->exists)
                @method('PUT')
            @endif

            <div>
                <label for="title" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Judul Berita *</label>
                <input type="text" id="title" name="title" value="{{ old('title', $article->title) }}" required
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-[#0d7a94]/40">
            </div>

            <div>
                <label for="excerpt" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Ringkasan Singkat *</label>
                <textarea id="excerpt" name="excerpt" rows="2" required
                          class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-[#0d7a94]/40">{{ old('excerpt', $article->excerpt) }}</textarea>
            </div>

            <div>
                <label for="content" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Isi Berita *</label>
                <textarea id="content" name="content" rows="8" required
                          class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-[#0d7a94]/40">{{ old('content', $article->content) }}</textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="published_at" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Tanggal Publikasi</label>
                    <input type="datetime-local"
                           id="published_at"
                           name="published_at"
                           value="{{ old('published_at', ($article->published_at ?? now())->format('Y-m-d\TH:i')) }}"
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-[#0d7a94]/40">
                </div>

                <div class="flex items-center pt-6">
                    <label class="inline-flex items-center gap-2.5 cursor-pointer">
                        <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $article->exists ? $article->is_published : true))
                               class="rounded border-slate-300 text-[#0b5584] focus:ring-[#0d7a94]">
                        <span class="text-sm font-semibold text-[#0b2c5f]">Publikasikan Berita</span>
                    </label>
                </div>
            </div>

            <div>
                <label for="thumbnail" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Thumbnail Berita (JPG/PNG/WebP, maks 2MB)</label>
                <input type="file" id="thumbnail" name="thumbnail" accept="image/*" data-preview-target="article-thumb-preview"
                       class="block w-full text-sm text-slate-600 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-sky-50 file:text-[#0b5584] hover:file:bg-sky-100">

                <div class="mt-3 flex items-center gap-4">
                    <img id="article-thumb-preview"
                         src="{{ $article->thumbnail_url ?? '' }}"
                         alt="Preview thumbnail"
                         class="w-32 h-22 object-cover rounded-xl border border-slate-200 {{ $article->thumbnail_url ? '' : 'hidden' }}">
                    @if($article->thumbnail_url)
                        <label class="inline-flex items-center gap-2 text-xs text-red-600 cursor-pointer">
                            <input type="checkbox" name="remove_thumbnail" value="1" class="rounded border-slate-300 text-red-600">
                            <span>Hapus thumbnail saat ini</span>
                        </label>
                    @endif
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                <a href="{{ route('admin.articles.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-300 text-sm font-semibold text-slate-600 hover:bg-slate-50 transition">Batal</a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#0b5584] text-white text-sm font-semibold hover:bg-[#0b2c5f] transition">
                    {{ $article->exists ? 'Simpan Perubahan' : 'Terbitkan Berita' }}
                </button>
            </div>
        </form>
    </div>
@endsection
