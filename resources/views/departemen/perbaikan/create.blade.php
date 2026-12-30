@extends('layouts.app')
@section('title', 'Ajukan Perbaikan')
@section('page-title', 'Ajukan Perbaikan Aset')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-2xl shadow-card p-6 sm:p-8">
        <div class="mb-6">
            <h2 class="text-lg font-semibold text-slate-800">Form Pengajuan Perbaikan</h2>
            <p class="text-sm text-slate-500 mt-1">Pengajuan akan dikirim ke Admin Support untuk diverifikasi.</p>
        </div>

        <form method="POST" action="{{ route('departemen.perbaikan.store') }}" enctype="multipart/form-data" class="space-y-5">
            @csrf

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Pilih Aset <span class="text-red-500">*</span></label>
                <select name="id_aset" required
                    class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary-300 outline-none bg-white @error('id_aset') border-red-400 @enderror">
                    <option value="">-- Pilih Aset --</option>
                    @foreach($aset as $a)
                        <option value="{{ $a->id_aset }}"
                            {{ old('id_aset', $selectedAset?->id_aset) == $a->id_aset ? 'selected' : '' }}>
                            {{ $a->nama_aset }} ({{ $a->kode_aset }})
                        </option>
                    @endforeach
                </select>
                @error('id_aset')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Deskripsi Kerusakan <span class="text-red-500">*</span></label>
                <textarea name="deskripsi_kerusakan" rows="4" required
                    class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary-300 outline-none resize-none @error('deskripsi_kerusakan') border-red-400 @enderror"
                    placeholder="Jelaskan kerusakan secara detail (minimal 10 karakter)...">{{ old('deskripsi_kerusakan') }}</textarea>
                @error('deskripsi_kerusakan')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Estimasi Biaya Perbaikan (Rp)</label>
                <input type="number" name="estimasi_biaya" value="{{ old('estimasi_biaya') }}" min="0" step="1000"
                    class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary-300 outline-none"
                    placeholder="Opsional">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Foto Kerusakan</label>
                <input type="file" name="foto[]" multiple accept="image/*"
                    class="w-full text-sm text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-medium file:bg-orange-50 file:text-orange-700 hover:file:bg-orange-100">
                <p class="text-xs text-slate-400 mt-1">JPG, PNG, WEBP – maks 3MB per file. Bisa upload lebih dari 1 foto.</p>
            </div>

            <div class="bg-amber-50 border border-amber-200 rounded-xl p-4 text-sm text-amber-800">
                <p class="font-medium mb-1">⚠️ Perhatian</p>
                <p>Setelah diajukan, pengajuan tidak dapat diubah. Pastikan deskripsi kerusakan sudah lengkap dan benar.</p>
            </div>

            <div class="flex items-center justify-end gap-3 pt-2">
                <a href="{{ route('departemen.perbaikan.index') }}"
                   class="px-5 py-2.5 text-sm text-slate-600 border border-slate-200 rounded-xl hover:bg-slate-50 transition-colors">Batal</a>
                <button type="submit"
                    class="px-6 py-2.5 bg-orange-500 hover:bg-orange-600 text-white text-sm font-medium rounded-xl transition-colors">
                    Kirim Pengajuan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
