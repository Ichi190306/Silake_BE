@extends('layouts.admin')

@section('title', 'Kelola Layanan KB')
@section('page_title', 'Kelola Layanan KB')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <form action="{{ route('admin.services.index') }}" method="GET" class="flex gap-2 w-full sm:w-auto">
            <input type="search"
                   name="q"
                   value="{{ $search }}"
                   placeholder="Cari nama layanan KB..."
                   class="w-full sm:w-64 px-3.5 py-2 rounded-xl border border-slate-300 bg-white text-sm focus:outline-none focus:ring-2 focus:ring-[#0d7a94]/40">
            <button type="submit" class="px-4 py-2 rounded-xl bg-slate-800 text-white text-sm font-medium hover:bg-slate-900 transition">Cari</button>
        </form>

        <a href="{{ route('admin.services.create') }}" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-[#0d8a9e] text-white text-sm font-semibold hover:bg-[#0b5584] transition">
            <span>+ Tambah Layanan KB</span>
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
                    <tr>
                        <th class="px-5 py-3.5">Layanan</th>
                        <th class="px-5 py-3.5">Kategori</th>
                        <th class="px-5 py-3.5">Urutan</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($services as $service)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-14 h-10 rounded-lg bg-sky-50 overflow-hidden shrink-0 flex items-center justify-center">
                                        @if($service->image_url)
                                            <img src="{{ $service->image_url }}" alt="" class="w-full h-full object-cover">
                                        @else
                                            <span class="text-[10px] text-slate-400">Ikon</span>
                                        @endif
                                    </div>
                                    <div>
                                        <p class="font-semibold text-[#0b2c5f]">{{ $service->name }}</p>
                                        <p class="text-xs text-slate-500 line-clamp-1">{{ $service->short_description }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-4 text-slate-600">{{ $service->category ?? '-' }}</td>
                            <td class="px-5 py-4 text-slate-600">{{ $service->sort_order }}</td>
                            <td class="px-5 py-4 whitespace-nowrap">
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $service->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                                    {{ $service->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('admin.services.edit', $service) }}" class="px-3 py-1.5 rounded-lg bg-sky-50 text-[#0b5584] text-xs font-semibold hover:bg-sky-100 transition">Edit</a>
                                    <form action="{{ route('admin.services.destroy', $service) }}" method="POST" onsubmit="return confirm('Hapus layanan KB ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-3 py-1.5 rounded-lg bg-red-50 text-red-600 text-xs font-semibold hover:bg-red-100 transition">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center text-slate-500">Belum ada data layanan KB.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-6">
        {{ $services->links() }}
    </div>
@endsection
