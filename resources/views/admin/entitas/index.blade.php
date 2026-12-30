@extends('layouts.app')

@section('page-title', 'Manajemen Lembaga')

@section('content')
{{-- Page Header --}}
<div class="flex items-center justify-between mb-6">
    <div>
        <h2 class="text-xl font-bold text-slate-800">Lembaga</h2>
        <p class="text-sm text-slate-500 mt-0.5">Kelola lembaga / unit organisasi</p>
    </div>
    <a href="{{ route('admin.entitas.create') }}"
       class="bg-primary-600 hover:bg-primary-700 text-white px-4 py-2 rounded-xl text-sm font-medium transition-colors inline-flex items-center gap-2">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
        </svg>
        Tambah Lembaga
    </a>
</div>

{{-- Filter & Search --}}
<div class="bg-white rounded-2xl shadow-card p-6 mb-4">
    <form method="GET" action="{{ route('admin.entitas.index') }}" class="flex flex-col sm:flex-row gap-3">
        {{-- Search --}}
        <div class="relative flex-1">
            <span class="absolute inset-y-0 left-3 flex items-center pointer-events-none">
                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M21 21l-4.35-4.35M17 11A6 6 0 1 1 5 11a6 6 0 0 1 12 0z"/>
                </svg>
            </span>
            <input type="text" name="cari" value="{{ request('cari') }}"
                   placeholder="Cari nama lembaga..."
                   class="w-full pl-10 pr-4 py-2.5 rounded-full border border-slate-200 bg-slate-50 text-sm focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent"/>
        </div>

        {{-- Filter Jenis Pills --}}
        <div class="flex items-center gap-2 flex-wrap">
            <a href="{{ route('admin.entitas.index', array_merge(request()->except('jenis', 'page'), [])) }}"
               class="px-4 py-1.5 rounded-full text-sm font-medium transition-colors {{ !request('jenis') ? 'bg-primary-600 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                Semua
            </a>
            @foreach($jenisOptions as $jenis)
                <a href="{{ route('admin.entitas.index', array_merge(request()->except('jenis', 'page'), ['jenis' => $jenis])) }}"
                   class="px-4 py-1.5 rounded-full text-sm font-medium transition-colors {{ request('jenis') === $jenis ? 'bg-primary-600 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                    {{ $jenis }}
                </a>
            @endforeach
        </div>

        <button type="submit"
                class="bg-primary-600 hover:bg-primary-700 text-white px-4 py-2 rounded-xl text-sm font-medium transition-colors">
            Cari
        </button>
    </form>
</div>

{{-- Table --}}
<div class="bg-white rounded-2xl shadow-card overflow-hidden">
    @if($items->isEmpty())
        {{-- Empty State --}}
        <div class="flex flex-col items-center justify-center py-16 px-4 text-center">
            <div class="w-20 h-20 rounded-full bg-slate-100 flex items-center justify-center mb-4">
                <svg class="w-10 h-10 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                          d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                </svg>
            </div>
            <h3 class="text-slate-600 font-semibold mb-1">Belum ada lembaga</h3>
            <p class="text-slate-400 text-sm mb-4">
                @if(request('cari') || request('jenis'))
                    Tidak ada entitas yang sesuai dengan filter yang dipilih.
                @else
                    Mulai dengan menambahkan entitas pertama.
                @endif
            </p>
            @if(request('cari') || request('jenis'))
                <a href="{{ route('admin.entitas.index') }}"
                   class="bg-slate-100 hover:bg-slate-200 text-slate-700 px-4 py-2 rounded-xl text-sm font-medium transition-colors">
                    Hapus Filter
                </a>
            @else
                <a href="{{ route('admin.entitas.create') }}"
                   class="bg-primary-600 hover:bg-primary-700 text-white px-4 py-2 rounded-xl text-sm font-medium transition-colors">
                    Tambah Lembaga
                </a>
            @endif
        </div>
    @else
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wide">Kode</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wide">Nama Lembaga</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wide">Jenis</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wide">Departemen</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wide">Status</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wide">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @foreach($items as $entitas)
                        <tr class="hover:bg-slate-50 transition-colors">
                            <td class="px-4 py-3 text-sm text-slate-700">
                                <span class="font-mono text-xs bg-slate-100 px-2 py-0.5 rounded-lg">
                                    {{ $entitas->kode_entitas }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-sm text-slate-700">
                                <div class="font-medium text-slate-800">{{ $entitas->nama_entitas }}</div>
                                @if($entitas->induk_direktorat)
                                    <div class="text-xs text-slate-400 mt-0.5">{{ $entitas->induk_direktorat }}</div>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-sm text-slate-700">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                    {{ $entitas->jenis_entitas }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-sm text-slate-700">
                                <span class="font-semibold text-slate-800">{{ $entitas->departemen_count }}</span>
                                <span class="text-slate-400 text-xs ml-1">departemen</span>
                            </td>
                            <td class="px-4 py-3 text-sm">
                                @if($entitas->status_aktif)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800">
                                        Aktif
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                        Non-aktif
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-sm">
                                <div class="flex items-center gap-1.5">
                                    <a href="{{ route('admin.entitas.show', $entitas->id_entitas) }}"
                                       class="bg-slate-100 hover:bg-slate-200 text-slate-700 px-4 py-2 rounded-xl text-sm font-medium transition-colors">
                                        Lihat
                                    </a>
                                    <a href="{{ route('admin.entitas.edit', $entitas->id_entitas) }}"
                                       class="bg-slate-100 hover:bg-slate-200 text-slate-700 px-4 py-2 rounded-xl text-sm font-medium transition-colors">
                                        Edit
                                    </a>
                                    @if($entitas->status_aktif)
                                        <form method="POST"
                                              action="{{ route('admin.entitas.destroy', $entitas->id_entitas) }}"
                                              onsubmit="return confirm('Nonaktifkan entitas ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="bg-red-50 hover:bg-red-100 text-red-700 px-4 py-2 rounded-xl text-sm font-medium transition-colors">
                                                Nonaktifkan
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($items->hasPages())
            <div class="px-4 py-4 border-t border-slate-100">
                {{ $items->withQueryString()->links() }}
            </div>
        @endif
    @endif
</div>
@endsection
