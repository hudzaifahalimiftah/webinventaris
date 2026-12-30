@extends('layouts.app')

@section('page-title', 'Manajemen Departemen')

@section('content')

{{-- ── Flash: Akun baru berhasil dibuat ─────────────────────────────────── --}}
@if(session('sukses_akun'))
@php $akun = session('sukses_akun'); @endphp
<div class="mb-5 bg-emerald-50 border border-emerald-300 rounded-2xl p-5"
     x-data="{ salin: false }">
    <div class="flex items-start gap-3">
        <div class="w-9 h-9 bg-emerald-500 rounded-xl flex items-center justify-center flex-shrink-0">
            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
        </div>
        <div class="flex-1 min-w-0">
            <p class="font-semibold text-emerald-800">
                Departemen "{{ $akun['departemen'] }}" berhasil dibuat!
            </p>
            <p class="text-sm text-emerald-700 mt-1">
                Akun Admin Departemen sudah dibuat. Teruskan informasi login berikut kepada admin yang bersangkutan:
            </p>
            <div class="mt-3 bg-white border border-emerald-200 rounded-xl p-4 space-y-2 text-sm font-mono">
                <div class="flex items-center justify-between gap-4">
                    <span class="text-slate-500 font-sans font-medium text-xs uppercase tracking-wide">Username</span>
                    <span class="text-slate-800 select-all">{{ $akun['username'] }}</span>
                </div>
                <div class="border-t border-emerald-100 pt-2 flex items-center justify-between gap-4">
                    <span class="text-slate-500 font-sans font-medium text-xs uppercase tracking-wide">Password</span>
                    <div class="flex items-center gap-2">
                        <span class="text-slate-800 select-all tracking-widest" id="pwd-value">{{ $akun['password'] }}</span>
                        <button type="button"
                                onclick="navigator.clipboard.writeText('{{ $akun['password'] }}').then(() => { this.textContent = '✓'; setTimeout(() => this.textContent = 'Salin', 2000); })"
                                class="text-xs text-emerald-600 hover:text-emerald-800 border border-emerald-200 hover:border-emerald-400 px-2.5 py-1 rounded-lg transition-colors flex-shrink-0">
                            Salin
                        </button>
                    </div>
                </div>
            </div>
            <p class="text-xs text-amber-600 mt-2 font-medium">
                ℹ Admin Departemen akan diminta mengisi email Gmail-nya saat pertama kali login.
            </p>
            <p class="text-xs text-slate-500 mt-1">
                Password awal dapat diubah kapan saja melalui menu Profil.
            </p>
        </div>
    </div>
</div>
@endif

{{-- Page Header --}}
<div class="flex items-center justify-between mb-6">
    <div>
        <h2 class="text-xl font-bold text-slate-800">Departemen</h2>
        <p class="text-sm text-slate-500 mt-0.5">Kelola departemen dan akun admin-nya</p>
    </div>
    <a href="{{ route('admin.departemen.create') }}"
       class="bg-primary-600 hover:bg-primary-700 text-white px-4 py-2 rounded-xl text-sm font-medium transition-colors inline-flex items-center gap-2">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
        </svg>
        Tambah Departemen
    </a>
</div>

{{-- Filter & Search --}}
<div class="bg-white rounded-2xl shadow-card p-6 mb-4">
    <form method="GET" action="{{ route('admin.departemen.index') }}" class="flex flex-col sm:flex-row gap-3">
        {{-- Search --}}
        <div class="relative flex-1">
            <span class="absolute inset-y-0 left-3 flex items-center pointer-events-none">
                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M21 21l-4.35-4.35M17 11A6 6 0 1 1 5 11a6 6 0 0 1 12 0z"/>
                </svg>
            </span>
            <input type="text" name="cari" value="{{ request('cari') }}"
                   placeholder="Cari nama atau kode departemen..."
                   class="w-full pl-10 pr-4 py-2.5 rounded-full border border-slate-200 bg-slate-50 text-sm focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent"/>
        </div>

        {{-- Filter by Entitas --}}
        <div>
            <select name="id_entitas"
                    class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-sm focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                <option value="">Semua Entitas</option>
                @foreach($entitasList as $entitas)
                    <option value="{{ $entitas->id_entitas }}" {{ request('id_entitas') === $entitas->id_entitas ? 'selected' : '' }}>
                        {{ $entitas->nama_entitas }}
                    </option>
                @endforeach
            </select>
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
                          d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
            </div>
            <h3 class="text-slate-600 font-semibold mb-1">Belum ada departemen</h3>
            <p class="text-slate-400 text-sm mb-4">
                @if(request('cari') || request('id_entitas'))
                    Tidak ada departemen yang sesuai dengan filter.
                @else
                    Mulai dengan menambahkan departemen pertama.
                @endif
            </p>
            @if(request('cari') || request('id_entitas'))
                <a href="{{ route('admin.departemen.index') }}"
                   class="bg-slate-100 hover:bg-slate-200 text-slate-700 px-4 py-2 rounded-xl text-sm font-medium transition-colors">
                    Hapus Filter
                </a>
            @else
                <a href="{{ route('admin.departemen.create') }}"
                   class="bg-primary-600 hover:bg-primary-700 text-white px-4 py-2 rounded-xl text-sm font-medium transition-colors">
                    Tambah Departemen
                </a>
            @endif
        </div>
    @else
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wide">Kode</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wide">Nama Departemen</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wide">Entitas</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wide">Akun Login</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wide">Status</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wide">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @foreach($items as $departemen)
                        @php
                            $adminAkun = $departemen->pengguna->first();
                        @endphp
                        <tr class="hover:bg-slate-50 transition-colors">
                            <td class="px-4 py-3 text-sm text-slate-700">
                                <span class="font-mono text-xs bg-slate-100 px-2 py-0.5 rounded-lg">
                                    {{ $departemen->kode_departemen }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-sm text-slate-700 font-medium text-slate-800">
                                {{ $departemen->nama_departemen }}
                            </td>
                            <td class="px-4 py-3 text-sm text-slate-700">
                                @if($departemen->entitas)
                                    <div class="text-slate-800 text-sm">{{ $departemen->entitas->nama_entitas }}</div>
                                    <div class="text-xs text-slate-400 mt-0.5">{{ $departemen->entitas->jenis_entitas }}</div>
                                @else
                                    <span class="text-slate-400 text-xs">—</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-sm text-slate-700">
                                @if($adminAkun)
                                    <div class="text-slate-800 text-sm">{{ $adminAkun->nama_lengkap }}</div>
                                    <div class="text-xs text-primary-600 mt-0.5">{{ $adminAkun->email }}</div>
                                    @if(!$adminAkun->status_aktif)
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800 mt-1">
                                            Non-aktif
                                        </span>
                                    @endif
                                @else
                                    <span class="text-slate-400 text-xs">Belum ada akun</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-sm">
                                @if($departemen->status_aktif)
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
                                    <a href="{{ route('admin.departemen.edit', $departemen->id_departemen) }}"
                                       class="bg-slate-100 hover:bg-slate-200 text-slate-700 px-4 py-2 rounded-xl text-sm font-medium transition-colors">
                                        Edit
                                    </a>
                                    @if($departemen->status_aktif)
                                        <form method="POST"
                                              action="{{ route('admin.departemen.destroy', $departemen->id_departemen) }}"
                                              onsubmit="return confirm('Nonaktifkan departemen ini?')">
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
