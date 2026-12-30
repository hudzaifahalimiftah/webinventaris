@extends('layouts.app')

@section('page-title', 'Manajemen Pengguna')

@section('content')
{{-- Page Header --}}
<div class="flex items-center justify-between mb-6">
    <div>
        <h2 class="text-xl font-bold text-slate-800">Pengguna</h2>
        <p class="text-sm text-slate-500 mt-0.5">Kelola akun pengguna sistem</p>
    </div>
    <a href="{{ route('admin.pengguna.create') }}"
       class="bg-primary-600 hover:bg-primary-700 text-white px-4 py-2 rounded-xl text-sm font-medium transition-colors inline-flex items-center gap-2">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
        </svg>
        Tambah Pengguna
    </a>
</div>

{{-- Filter & Search --}}
<div class="bg-white rounded-2xl shadow-card p-6 mb-4">
    <form method="GET" action="{{ route('admin.pengguna.index') }}" class="flex flex-col sm:flex-row gap-3">
        {{-- Search --}}
        <div class="relative flex-1">
            <span class="absolute inset-y-0 left-3 flex items-center pointer-events-none">
                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M21 21l-4.35-4.35M17 11A6 6 0 1 1 5 11a6 6 0 0 1 12 0z"/>
                </svg>
            </span>
            <input type="text" name="cari" value="{{ request('cari') }}"
                   placeholder="Cari nama atau username..."
                   class="w-full pl-10 pr-4 py-2.5 rounded-full border border-slate-200 bg-slate-50 text-sm focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent"/>
        </div>

        {{-- Filter Pills by Peran --}}
        <div class="flex items-center gap-2 flex-wrap">
            <a href="{{ route('admin.pengguna.index', array_merge(request()->except('peran', 'page'), [])) }}"
               class="px-4 py-1.5 rounded-full text-sm font-medium transition-colors {{ !request('peran') ? 'bg-primary-600 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                Semua
            </a>
            <a href="{{ route('admin.pengguna.index', array_merge(request()->except('peran', 'page'), ['peran' => 'admin_support'])) }}"
               class="px-4 py-1.5 rounded-full text-sm font-medium transition-colors {{ request('peran') === 'admin_support' ? 'bg-primary-600 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                Admin Support
            </a>
            <a href="{{ route('admin.pengguna.index', array_merge(request()->except('peran', 'page'), ['peran' => 'admin_departemen'])) }}"
               class="px-4 py-1.5 rounded-full text-sm font-medium transition-colors {{ request('peran') === 'admin_departemen' ? 'bg-primary-600 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                Admin Departemen
            </a>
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
        <div class="flex flex-col items-center justify-center py-16 px-4 text-center">
            <div class="w-20 h-20 rounded-full bg-slate-100 flex items-center justify-center mb-4">
                <svg class="w-10 h-10 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                          d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
            </div>
            <h3 class="text-slate-600 font-semibold mb-1">Belum ada pengguna</h3>
            <p class="text-slate-400 text-sm mb-4">
                @if(request('cari') || request('peran'))
                    Tidak ada pengguna yang sesuai dengan filter.
                @else
                    Mulai dengan menambahkan pengguna pertama.
                @endif
            </p>
            @if(request('cari') || request('peran'))
                <a href="{{ route('admin.pengguna.index') }}"
                   class="bg-slate-100 hover:bg-slate-200 text-slate-700 px-4 py-2 rounded-xl text-sm font-medium transition-colors">
                    Hapus Filter
                </a>
            @else
                <a href="{{ route('admin.pengguna.create') }}"
                   class="bg-primary-600 hover:bg-primary-700 text-white px-4 py-2 rounded-xl text-sm font-medium transition-colors">
                    Tambah Pengguna
                </a>
            @endif
        </div>
    @else
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wide">Nama</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wide">Username</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wide">Peran</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wide">Departemen</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wide">Status</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wide">Terakhir Login</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wide">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @foreach($items as $pengguna)
                        <tr class="hover:bg-slate-50 transition-colors">
                            <td class="px-4 py-3 text-sm">
                                <div class="flex items-center gap-2.5">
                                    <div class="w-8 h-8 rounded-full bg-primary-100 flex items-center justify-center flex-shrink-0">
                                        <span class="text-primary-700 text-xs font-semibold">
                                            {{ strtoupper(substr($pengguna->nama_lengkap, 0, 1)) }}
                                        </span>
                                    </div>
                                    <span class="font-medium text-slate-800">{{ $pengguna->nama_lengkap }}</span>
                                </div>
                            </td>
                            <td class="px-4 py-3 text-sm text-slate-600">
                                <span class="font-mono text-slate-700">{{ $pengguna->username }}</span>
                                @if($pengguna->email)
                                    <div class="text-xs text-slate-400 mt-0.5">{{ $pengguna->email }}</div>
                                @else
                                    <div class="text-xs text-amber-500 mt-0.5">Email belum diisi</div>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-sm">
                                @if($pengguna->peran === 'admin_support')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-primary-100 text-primary-800">
                                        Admin Support
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                        Admin Departemen
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-sm text-slate-700">
                                @if($pengguna->departemen)
                                    <div class="text-slate-800 text-sm">{{ $pengguna->departemen->nama_departemen }}</div>
                                    @if($pengguna->departemen->entitas)
                                        <div class="text-xs text-slate-400 mt-0.5">{{ $pengguna->departemen->entitas->nama_entitas }}</div>
                                    @endif
                                @else
                                    <span class="text-slate-400 text-xs">—</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-sm">
                                @if($pengguna->status_aktif)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800">
                                        Aktif
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                        Non-aktif
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-sm text-slate-500">
                                @if($pengguna->terakhir_login)
                                    {{ $pengguna->terakhir_login->diffForHumans() }}
                                @else
                                    <span class="text-slate-400 text-xs">Belum pernah</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-sm">
                                <div class="flex items-center gap-1.5 flex-wrap">
                                    <a href="{{ route('admin.pengguna.edit', $pengguna->id_pengguna) }}"
                                       class="bg-slate-100 hover:bg-slate-200 text-slate-700 px-4 py-2 rounded-xl text-sm font-medium transition-colors">
                                        Edit
                                    </a>
                                    {{-- Reset Password = Edit dengan fokus ke field password --}}
                                    <a href="{{ route('admin.pengguna.edit', $pengguna->id_pengguna) }}#password"
                                       class="bg-slate-100 hover:bg-slate-200 text-slate-700 px-4 py-2 rounded-xl text-sm font-medium transition-colors">
                                        Reset Sandi
                                    </a>
                                    @if($pengguna->status_aktif && $pengguna->id_pengguna !== auth()->id())
                                        <form method="POST"
                                              action="{{ route('admin.pengguna.destroy', $pengguna->id_pengguna) }}"
                                              onsubmit="return confirm('Nonaktifkan pengguna ini?')">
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
