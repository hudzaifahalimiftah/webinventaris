@extends('layouts.app')
@section('title', 'Ajukan Penghapusan')
@section('page-title', 'Ajukan Penghapusan Aset')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-2xl shadow-card p-6 sm:p-8">
        <div class="mb-6">
            <h2 class="text-lg font-semibold text-slate-800">Form Pengajuan Penghapusan (Write-off)</h2>
            <p class="text-sm text-slate-500 mt-1">Aset yang dihapus tidak akan dihapus permanen dari sistem, namun berstatus non-aktif.</p>
        </div>

        <form method="POST" action="{{ route('departemen.penghapusan.store') }}" class="space-y-5">
            @csrf

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Pilih Aset <span class="text-red-500">*</span></label>
                <select name="id_aset" required
                    class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary-300 outline-none bg-white @error('id_aset') border-red-400 @enderror">
                    <option value="">-- Pilih Aset --</option>
                    @foreach($aset as $a)
                        <option value="{{ $a->id_aset }}" {{ old('id_aset', $selectedAset?->id_aset)==$a->id_aset?'selected':'' }}>
                            {{ $a->nama_aset }} ({{ $a->kode_aset }}) – {{ ucfirst(str_replace('_',' ',$a->kondisi)) }}
                        </option>
                    @endforeach
                </select>
                @error('id_aset')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Alasan Penghapusan <span class="text-red-500">*</span></label>
                <textarea name="alasan_penghapusan" rows="5" required
                    class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary-300 outline-none resize-none @error('alasan_penghapusan') border-red-400 @enderror"
                    placeholder="Contoh: Aset rusak berat tidak dapat diperbaiki lagi, kondisi sudah tidak layak pakai...">{{ old('alasan_penghapusan') }}</textarea>
                @error('alasan_penghapusan')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="bg-red-50 border border-red-200 rounded-xl p-4 text-sm text-red-800">
                <p class="font-medium mb-1">⚠️ Perhatian</p>
                <ul class="list-disc list-inside space-y-1 text-red-700">
                    <li>Pengajuan ini memerlukan persetujuan Admin Support</li>
                    <li>Aset yang disetujui penghapusannya akan berstatus <strong>Dihapuskan</strong></li>
                    <li>Data aset tetap tersimpan di sistem untuk keperluan audit</li>
                </ul>
            </div>

            <div class="flex items-center justify-end gap-3 pt-2">
                <a href="{{ route('departemen.penghapusan.index') }}"
                   class="px-5 py-2.5 text-sm text-slate-600 border border-slate-200 rounded-xl hover:bg-slate-50 transition-colors">Batal</a>
                <button type="submit"
                    class="px-6 py-2.5 bg-red-600 hover:bg-red-700 text-white text-sm font-medium rounded-xl transition-colors">
                    Kirim Pengajuan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
