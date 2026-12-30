@extends('layouts.app')

@section('page-title', 'Edit Pengguna')

@section('content')
{{-- Page Header --}}
<div class="flex items-center justify-between mb-6">
    <div class="flex items-center gap-3">
        <a href="{{ route('admin.pengguna.index') }}"
           class="p-2 rounded-xl text-slate-500 hover:bg-slate-100 transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
        <div>
            <h2 class="text-xl font-bold text-slate-800">Edit Pengguna</h2>
            <p class="text-sm text-slate-500 mt-0.5">{{ $pengguna->nama_lengkap }}</p>
        </div>
    </div>
</div>

<div class="max-w-2xl">
    <div class="bg-white rounded-2xl shadow-card p-6"
         x-data="{ peran: '{{ old('peran', $pengguna->peran) }}' }">
        <form method="POST" action="{{ route('admin.pengguna.update', $pengguna->id_pengguna) }}">
            @csrf
            @method('PUT')

            {{-- Nama Lengkap --}}
            <div class="mb-4">
                <label for="nama_lengkap" class="block text-sm font-medium text-slate-700 mb-1.5">
                    Nama Lengkap <span class="text-red-500">*</span>
                </label>
                <input type="text" id="nama_lengkap" name="nama_lengkap"
                       value="{{ old('nama_lengkap', $pengguna->nama_lengkap) }}"
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-sm focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent {{ $errors->has('nama_lengkap') ? 'border-red-300 bg-red-50' : '' }}">
                @if($errors->has('nama_lengkap'))
                    <p class="mt-1.5 text-xs text-red-600">{{ $errors->first('nama_lengkap') }}</p>
                @endif
            </div>

            {{-- Username --}}
            <div class="mb-4">
                <label for="username" class="block text-sm font-medium text-slate-700 mb-1.5">
                    Username <span class="text-red-500">*</span>
                </label>
                <input type="text" id="username" name="username"
                       value="{{ old('username', $pengguna->username) }}"
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-sm focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent {{ $errors->has('username') ? 'border-red-300 bg-red-50' : '' }}">
                <p class="mt-1 text-xs text-slate-400">Digunakan untuk login. Hanya huruf, angka, titik, dan underscore.</p>
                @if($errors->has('username'))
                    <p class="mt-1.5 text-xs text-red-600">{{ $errors->first('username') }}</p>
                @endif
            </div>

            {{-- Email --}}
            <div class="mb-4">
                <label for="email" class="block text-sm font-medium text-slate-700 mb-1.5">
                    Email Gmail
                    <span class="text-slate-400 font-normal">(opsional)</span>
                </label>
                <input type="email" id="email" name="email"
                       value="{{ old('email', $pengguna->email) }}"
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-sm focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent {{ $errors->has('email') ? 'border-red-300 bg-red-50' : '' }}"
                       placeholder="nama@gmail.com (opsional)">
                <p class="mt-1 text-xs text-slate-400">Harus alamat Gmail (<code class="bg-slate-100 px-1 rounded">@gmail.com</code>). Kosongkan jika Admin Departemen belum punya email — mereka akan diminta mengisi saat login.</p>
                @if($errors->has('email'))
                    <p class="mt-1.5 text-xs text-red-600">{{ $errors->first('email') }}</p>
                @endif
            </div>

            {{-- Kata Sandi Baru (opsional) --}}
            <div class="mb-4" id="password">
                <label for="password" class="block text-sm font-medium text-slate-700 mb-1.5">
                    Kata Sandi Baru
                    <span class="text-slate-400 font-normal">(kosongkan jika tidak ingin mengubah)</span>
                </label>
                <input type="password" id="password" name="password"
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-sm focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent {{ $errors->has('password') ? 'border-red-300 bg-red-50' : '' }}"
                       placeholder="Minimal 8 karakter">
                @if($errors->has('password'))
                    <p class="mt-1.5 text-xs text-red-600">{{ $errors->first('password') }}</p>
                @endif
            </div>

            {{-- Konfirmasi Kata Sandi --}}
            <div class="mb-4">
                <label for="password_confirmation" class="block text-sm font-medium text-slate-700 mb-1.5">
                    Konfirmasi Kata Sandi Baru
                </label>
                <input type="password" id="password_confirmation" name="password_confirmation"
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-sm focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent"
                       placeholder="Ulangi kata sandi baru">
            </div>

            {{-- Peran --}}
            <div class="mb-4">
                <label for="peran" class="block text-sm font-medium text-slate-700 mb-1.5">
                    Peran <span class="text-red-500">*</span>
                </label>
                <select id="peran" name="peran"
                        x-model="peran"
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-sm focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent {{ $errors->has('peran') ? 'border-red-300 bg-red-50' : '' }}">
                    <option value="admin_support" {{ old('peran', $pengguna->peran) === 'admin_support' ? 'selected' : '' }}>Admin Support</option>
                    <option value="admin_departemen" {{ old('peran', $pengguna->peran) === 'admin_departemen' ? 'selected' : '' }}>Admin Departemen</option>
                </select>
                @if($errors->has('peran'))
                    <p class="mt-1.5 text-xs text-red-600">{{ $errors->first('peran') }}</p>
                @endif
            </div>

            {{-- Departemen (hanya muncul jika peran = admin_departemen) --}}
            <div class="mb-4" x-show="peran === 'admin_departemen'" x-cloak>
                <label for="id_departemen" class="block text-sm font-medium text-slate-700 mb-1.5">
                    Departemen <span class="text-red-500">*</span>
                </label>
                <select id="id_departemen" name="id_departemen"
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-sm focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent {{ $errors->has('id_departemen') ? 'border-red-300 bg-red-50' : '' }}">
                    <option value="">-- Pilih Departemen --</option>
                    @foreach($departemenList as $dept)
                        <option value="{{ $dept->id_departemen }}"
                            {{ old('id_departemen', $pengguna->id_departemen) === $dept->id_departemen ? 'selected' : '' }}>
                            {{ $dept->nama_departemen }}
                            @if($dept->entitas) – {{ $dept->entitas->nama_entitas }} @endif
                        </option>
                    @endforeach
                </select>
                @if($errors->has('id_departemen'))
                    <p class="mt-1.5 text-xs text-red-600">{{ $errors->first('id_departemen') }}</p>
                @endif
            </div>

            {{-- Nomor Telepon --}}
            <div class="mb-4">
                <label for="nomor_telepon" class="block text-sm font-medium text-slate-700 mb-1.5">
                    Nomor Telepon
                </label>
                <input type="text" id="nomor_telepon" name="nomor_telepon"
                       value="{{ old('nomor_telepon', $pengguna->nomor_telepon) }}"
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-sm focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent {{ $errors->has('nomor_telepon') ? 'border-red-300 bg-red-50' : '' }}"
                       placeholder="08xx-xxxx-xxxx (opsional)">
                @if($errors->has('nomor_telepon'))
                    <p class="mt-1.5 text-xs text-red-600">{{ $errors->first('nomor_telepon') }}</p>
                @endif
            </div>

            {{-- Status Aktif --}}
            <div class="mb-6">
                @if($pengguna->id_pengguna === auth()->id())
                    <div class="flex items-center gap-2 p-3 bg-amber-50 border border-amber-200 rounded-xl text-sm text-amber-700">
                        <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                        </svg>
                        Tidak dapat mengubah status akun Anda sendiri.
                    </div>
                @else
                    <label class="flex items-center gap-3 cursor-pointer">
                        <input type="checkbox" name="status_aktif" value="1"
                               {{ old('status_aktif', $pengguna->status_aktif) ? 'checked' : '' }}
                               class="w-4 h-4 rounded border-slate-300 text-primary-600 focus:ring-primary-500">
                        <span class="text-sm font-medium text-slate-700">Status Aktif</span>
                    </label>
                @endif
            </div>

            {{-- Actions --}}
            <div class="flex items-center gap-3 pt-4 border-t border-slate-100">
                <button type="submit"
                        class="bg-primary-600 hover:bg-primary-700 text-white px-4 py-2 rounded-xl text-sm font-medium transition-colors">
                    Simpan Perubahan
                </button>
                <a href="{{ route('admin.pengguna.index') }}"
                   class="bg-slate-100 hover:bg-slate-200 text-slate-700 px-4 py-2 rounded-xl text-sm font-medium transition-colors">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
