@extends('layouts.app')
@section('title', 'Profil Saya')
@section('page-title', 'Profil Saya')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">

    {{-- ─── Foto Profil + Info Singkat ─────────────────────────────────────── --}}
    <div class="bg-white rounded-2xl shadow-card p-6 flex items-center gap-5">
        <div class="relative flex-shrink-0">
            @if($user->foto_profil)
                <img src="{{ $user->foto_profil_url }}"
                     alt="Foto {{ $user->nama_lengkap }}"
                     class="w-20 h-20 rounded-2xl object-cover border-2 border-primary-200">
            @else
                <div class="w-20 h-20 rounded-2xl bg-primary-100 flex items-center justify-center border-2 border-primary-200">
                    <span class="text-primary-700 font-bold text-2xl">{{ $user->inisial_nama }}</span>
                </div>
            @endif

            {{-- Tombol ganti foto --}}
            <label for="foto-upload"
                   class="absolute -bottom-1 -right-1 w-7 h-7 bg-primary-600 hover:bg-primary-700 rounded-full flex items-center justify-center cursor-pointer transition-colors shadow-sm"
                   title="Ganti foto">
                <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
            </label>

            {{-- Form upload foto (hidden, trigger via label) --}}
            <form method="POST" action="{{ route('profile.foto') }}" enctype="multipart/form-data" id="form-foto">
                @csrf
                <input type="file" id="foto-upload" name="foto_profil"
                       accept="image/jpeg,image/png,image/webp"
                       class="hidden"
                       onchange="this.form.submit()">
            </form>
        </div>

        <div class="flex-1 min-w-0">
            <h2 class="font-semibold text-slate-800 text-base truncate">{{ $user->nama_lengkap }}</h2>
            <p class="text-sm text-slate-500 truncate">{{ $user->email }}</p>
            <div class="flex items-center gap-2 mt-2">
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-primary-100 text-primary-700">
                    {{ $user->peran === 'admin_support' ? 'Admin Support' : 'Admin Departemen' }}
                </span>
                @if($user->peran === 'admin_departemen' && $user->departemen)
                    <span class="text-xs text-slate-400">{{ $user->departemen->nama_departemen }}</span>
                @endif
            </div>

            @if($user->foto_profil)
                <form method="POST" action="{{ route('profile.foto.hapus') }}" class="mt-2" onsubmit="return confirm('Hapus foto profil?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-xs text-red-500 hover:text-red-700 transition-colors">
                        Hapus foto
                    </button>
                </form>
            @endif
        </div>
    </div>

    {{-- Flash dari upload foto --}}
    @if(session('status') === 'foto-updated')
        <div class="p-4 bg-green-50 border border-green-200 text-green-800 rounded-2xl text-sm"
             x-data x-init="setTimeout(() => $el.remove(), 3000)">
            Foto profil berhasil diperbarui.
        </div>
    @endif
    @if(session('status') === 'foto-deleted')
        <div class="p-4 bg-slate-50 border border-slate-200 text-slate-700 rounded-2xl text-sm"
             x-data x-init="setTimeout(() => $el.remove(), 3000)">
            Foto profil berhasil dihapus.
        </div>
    @endif
    @error('foto_profil')
        <div class="p-4 bg-red-50 border border-red-200 text-red-800 rounded-2xl text-sm">
            {{ $message }}
        </div>
    @enderror

    {{-- ─── Edit Data Diri ──────────────────────────────────────────────────── --}}
    <div class="bg-white rounded-2xl shadow-card p-6">
        <h3 class="font-semibold text-slate-700 mb-1">Data Diri</h3>
        <p class="text-sm text-slate-400 mb-5">Perbarui nama lengkap dan nomor telepon Anda.</p>

        <form method="POST" action="{{ route('profile.update') }}" class="space-y-4">
            @csrf
            @method('PATCH')

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">
                    Nama Lengkap <span class="text-red-500">*</span>
                </label>
                <input type="text" name="nama_lengkap"
                       value="{{ old('nama_lengkap', $user->nama_lengkap) }}"
                       required maxlength="150"
                       class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary-300 outline-none
                              @error('nama_lengkap') border-red-400 @enderror">
                @error('nama_lengkap')
                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Nomor Telepon</label>
                <input type="tel" name="nomor_telepon"
                       value="{{ old('nomor_telepon', $user->nomor_telepon) }}"
                       maxlength="20"
                       placeholder="Contoh: 0812-3456-7890"
                       class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary-300 outline-none
                              @error('nomor_telepon') border-red-400 @enderror">
                @error('nomor_telepon')
                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center gap-3 pt-1">
                <button type="submit"
                        class="px-5 py-2.5 bg-primary-600 hover:bg-primary-700 text-white text-sm font-medium rounded-xl transition-colors">
                    Simpan Perubahan
                </button>
                @if(session('status') === 'profile-updated')
                    <p class="text-sm text-emerald-600 font-medium"
                       x-data x-init="setTimeout(() => $el.remove(), 3000)">
                        ✓ Tersimpan
                    </p>
                @endif
            </div>
        </form>
    </div>

    {{-- ─── Info Akun (read-only) ────────────────────────────────────────────── --}}
    <div class="bg-white rounded-2xl shadow-card p-6">
        <h3 class="font-semibold text-slate-700 mb-1">Informasi Akun</h3>
        <p class="text-sm text-slate-400 mb-5">Data ini dikelola oleh Admin Support dan tidak dapat diubah sendiri.</p>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
            <div>
                <p class="text-xs text-slate-400 uppercase tracking-wide font-medium mb-1">Email</p>
                <p class="text-slate-700 font-medium">{{ $user->email }}</p>
            </div>
            <div>
                <p class="text-xs text-slate-400 uppercase tracking-wide font-medium mb-1">Peran</p>
                <p class="text-slate-700 font-medium">
                    {{ $user->peran === 'admin_support' ? 'Admin Support (Pusat)' : 'Admin Departemen' }}
                </p>
            </div>
            @if($user->peran === 'admin_departemen' && $user->departemen)
            <div>
                <p class="text-xs text-slate-400 uppercase tracking-wide font-medium mb-1">Departemen</p>
                <p class="text-slate-700 font-medium">{{ $user->departemen->nama_departemen }}</p>
            </div>
            @if($user->departemen->entitas)
            <div>
                <p class="text-xs text-slate-400 uppercase tracking-wide font-medium mb-1">Lembaga / Unit</p>
                <p class="text-slate-700 font-medium">{{ $user->departemen->entitas->nama_entitas }}</p>
            </div>
            @endif
            @endif
            <div>
                <p class="text-xs text-slate-400 uppercase tracking-wide font-medium mb-1">Status Akun</p>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                             {{ $user->status_aktif ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700' }}">
                    {{ $user->status_aktif ? 'Aktif' : 'Non-Aktif' }}
                </span>
            </div>
            @if($user->terakhir_login)
            <div>
                <p class="text-xs text-slate-400 uppercase tracking-wide font-medium mb-1">Login Terakhir</p>
                <p class="text-slate-700">{{ $user->terakhir_login->format('d M Y, H:i') }}</p>
            </div>
            @endif
        </div>
    </div>

    {{-- ─── Ganti Password ───────────────────────────────────────────────────── --}}
    <div class="bg-white rounded-2xl shadow-card p-6">
        <h3 class="font-semibold text-slate-700 mb-1">Ganti Password</h3>
        <p class="text-sm text-slate-400 mb-5">Pastikan password baru Anda cukup panjang dan tidak mudah ditebak.</p>

        <form method="POST" action="{{ route('password.update') }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">
                    Password Saat Ini <span class="text-red-500">*</span>
                </label>
                <input type="password" name="current_password" autocomplete="current-password"
                       class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary-300 outline-none
                              @if($errors->updatePassword->has('current_password')) border-red-400 @endif">
                @if($errors->updatePassword->has('current_password'))
                    <p class="text-xs text-red-500 mt-1">{{ $errors->updatePassword->first('current_password') }}</p>
                @endif
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">
                    Password Baru <span class="text-red-500">*</span>
                </label>
                <input type="password" name="password" autocomplete="new-password"
                       class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary-300 outline-none
                              @if($errors->updatePassword->has('password')) border-red-400 @endif">
                @if($errors->updatePassword->has('password'))
                    <p class="text-xs text-red-500 mt-1">{{ $errors->updatePassword->first('password') }}</p>
                @endif
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">
                    Konfirmasi Password Baru <span class="text-red-500">*</span>
                </label>
                <input type="password" name="password_confirmation" autocomplete="new-password"
                       class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary-300 outline-none">
            </div>

            <div class="flex items-center gap-3 pt-1">
                <button type="submit"
                        class="px-5 py-2.5 bg-slate-700 hover:bg-slate-800 text-white text-sm font-medium rounded-xl transition-colors">
                    Perbarui Password
                </button>
                @if(session('status') === 'password-updated')
                    <p class="text-sm text-emerald-600 font-medium"
                       x-data x-init="setTimeout(() => $el.remove(), 3000)">
                        ✓ Password berhasil diperbarui
                    </p>
                @endif
            </div>
        </form>
    </div>

</div>
@endsection
