@extends('layouts.app')
@section('title', 'Ajukan Mutasi')
@section('page-title', 'Ajukan Mutasi Aset')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-2xl shadow-card p-6 sm:p-8">
        <div class="mb-6">
            <h2 class="text-lg font-semibold text-slate-800">Form Pengajuan Mutasi</h2>
            <p class="text-sm text-slate-500 mt-1">Mutasi memindahkan kepemilikan aset ke departemen lain. Butuh persetujuan Admin Support.</p>
        </div>

        <form method="POST" action="{{ route('departemen.mutasi.store') }}" class="space-y-5">
            @csrf

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Aset yang Dimutasi <span class="text-red-500">*</span></label>
                <select name="id_aset" required
                    class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary-300 outline-none bg-white @error('id_aset') border-red-400 @enderror">
                    <option value="">-- Pilih Aset --</option>
                    @forelse($aset as $a)
                        <option value="{{ $a->id_aset }}" {{ old('id_aset', $selectedAset?->id_aset)==$a->id_aset?'selected':'' }}>
                            {{ $a->nama_aset }} ({{ $a->kode_aset }})
                        </option>
                    @empty
                        <option disabled>Tidak ada aset tersedia untuk dimutasi</option>
                    @endforelse
                </select>
                @error('id_aset')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Departemen Tujuan <span class="text-red-500">*</span></label>
                <select name="id_departemen_tujuan" required
                    class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary-300 outline-none bg-white @error('id_departemen_tujuan') border-red-400 @enderror">
                    <option value="">-- Pilih Departemen Tujuan --</option>
                    @foreach($departemenTujuan as $dept)
                        <option value="{{ $dept->id_departemen }}" {{ old('id_departemen_tujuan')==$dept->id_departemen?'selected':'' }}>
                            {{ $dept->nama_departemen }} – {{ $dept->entitas->nama_entitas ?? '' }}
                        </option>
                    @endforeach
                </select>
                @error('id_departemen_tujuan')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Alasan Mutasi <span class="text-red-500">*</span></label>
                <textarea name="alasan_mutasi" rows="4" required
                    class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary-300 outline-none resize-none @error('alasan_mutasi') border-red-400 @enderror"
                    placeholder="Jelaskan alasan pemindahan aset ini (minimal 10 karakter)...">{{ old('alasan_mutasi') }}</textarea>
                @error('alasan_mutasi')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="bg-violet-50 border border-violet-200 rounded-xl p-4 text-sm text-violet-800">
                <p class="font-medium mb-1">📋 Proses Mutasi</p>
                <ol class="list-decimal list-inside space-y-1 text-violet-700">
                    <li>Pengajuan dikirim ke Admin Support</li>
                    <li>Admin Support menyetujui atau menolak</li>
                    <li>Jika disetujui, kepemilikan aset berpindah otomatis</li>
                    <li>Berita Acara Serah Terima dapat diunduh</li>
                </ol>
            </div>

            <div class="flex items-center justify-end gap-3 pt-2">
                <a href="{{ route('departemen.mutasi.index') }}"
                   class="px-5 py-2.5 text-sm text-slate-600 border border-slate-200 rounded-xl hover:bg-slate-50 transition-colors">Batal</a>
                <button type="submit"
                    class="px-6 py-2.5 bg-violet-600 hover:bg-violet-700 text-white text-sm font-medium rounded-xl transition-colors">
                    Kirim Pengajuan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
