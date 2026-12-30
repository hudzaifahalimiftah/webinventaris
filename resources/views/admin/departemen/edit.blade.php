@extends('layouts.app')

@section('page-title', 'Edit Departemen')

@section('content')
{{-- Page Header --}}
<div class="flex items-center justify-between mb-6">
    <div class="flex items-center gap-3">
        <a href="{{ route('admin.departemen.index') }}"
           class="p-2 rounded-xl text-slate-500 hover:bg-slate-100 transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
        <div>
            <h2 class="text-xl font-bold text-slate-800">Edit Departemen</h2>
            <p class="text-sm text-slate-500 mt-0.5">{{ $departemen->nama_departemen }}</p>
        </div>
    </div>
</div>

<div class="max-w-2xl">
    <div class="bg-white rounded-2xl shadow-card p-6">
        <form method="POST" action="{{ route('admin.departemen.update', $departemen->id_departemen) }}">
            @csrf
            @method('PUT')

            {{-- Entitas --}}
            <div class="mb-4">
                <label for="id_entitas" class="block text-sm font-medium text-slate-700 mb-1.5">
                    Entitas <span class="text-red-500">*</span>
                </label>
                <select id="id_entitas" name="id_entitas"
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-sm focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent {{ $errors->has('id_entitas') ? 'border-red-300 bg-red-50' : '' }}">
                    <option value="">-- Pilih Entitas --</option>
                    @foreach($entitas as $e)
                        <option value="{{ $e->id_entitas }}"
                            {{ old('id_entitas', $departemen->id_entitas) === $e->id_entitas ? 'selected' : '' }}>
                            {{ $e->nama_entitas }} ({{ $e->jenis_entitas }})
                        </option>
                    @endforeach
                </select>
                @if($errors->has('id_entitas'))
                    <p class="mt-1.5 text-xs text-red-600">{{ $errors->first('id_entitas') }}</p>
                @endif
            </div>

            {{-- Kode Departemen --}}
            <div class="mb-4">
                <label for="kode_departemen" class="block text-sm font-medium text-slate-700 mb-1.5">
                    Kode Departemen <span class="text-red-500">*</span>
                </label>
                <input type="text" id="kode_departemen" name="kode_departemen"
                       value="{{ old('kode_departemen', $departemen->kode_departemen) }}"
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-sm focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent {{ $errors->has('kode_departemen') ? 'border-red-300 bg-red-50' : '' }}"
                       style="text-transform: uppercase;">
                @if($errors->has('kode_departemen'))
                    <p class="mt-1.5 text-xs text-red-600">{{ $errors->first('kode_departemen') }}</p>
                @endif
            </div>

            {{-- Nama Departemen --}}
            <div class="mb-4">
                <label for="nama_departemen" class="block text-sm font-medium text-slate-700 mb-1.5">
                    Nama Departemen <span class="text-red-500">*</span>
                </label>
                <input type="text" id="nama_departemen" name="nama_departemen"
                       value="{{ old('nama_departemen', $departemen->nama_departemen) }}"
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-sm focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent {{ $errors->has('nama_departemen') ? 'border-red-300 bg-red-50' : '' }}">
                @if($errors->has('nama_departemen'))
                    <p class="mt-1.5 text-xs text-red-600">{{ $errors->first('nama_departemen') }}</p>
                @endif
            </div>

            {{-- Status Aktif --}}
            <div class="mb-6">
                <label class="flex items-center gap-3 cursor-pointer">
                    <input type="checkbox" name="status_aktif" value="1"
                           {{ old('status_aktif', $departemen->status_aktif) ? 'checked' : '' }}
                           class="w-4 h-4 rounded border-slate-300 text-primary-600 focus:ring-primary-500">
                    <span class="text-sm font-medium text-slate-700">Status Aktif</span>
                </label>
            </div>

            {{-- Actions --}}
            <div class="flex items-center gap-3 pt-4 border-t border-slate-100">
                <button type="submit"
                        class="bg-primary-600 hover:bg-primary-700 text-white px-4 py-2 rounded-xl text-sm font-medium transition-colors">
                    Simpan Perubahan
                </button>
                <a href="{{ route('admin.departemen.index') }}"
                   class="bg-slate-100 hover:bg-slate-200 text-slate-700 px-4 py-2 rounded-xl text-sm font-medium transition-colors">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
