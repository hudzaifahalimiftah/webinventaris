@extends('layouts.app')
@section('title', 'Edit Aset')
@section('page-title', 'Edit Aset')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-white rounded-2xl shadow-card p-6 sm:p-8">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h2 class="text-lg font-semibold text-slate-800">Edit: {{ $aset->nama_aset }}</h2>
                <p class="text-sm font-mono text-primary-600 mt-0.5">{{ $aset->kode_aset }}</p>
            </div>
            <a href="{{ route('departemen.aset.show', $aset->id_aset) }}"
               class="text-sm text-slate-500 hover:text-slate-700">← Kembali</a>
        </div>

        <form method="POST" action="{{ route('departemen.aset.update', $aset->id_aset) }}" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div class="sm:col-span-2">
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Nama Aset <span class="text-red-500">*</span></label>
                    <input type="text" name="nama_aset" value="{{ old('nama_aset', $aset->nama_aset) }}" required
                        class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary-300 outline-none">
                    @error('nama_aset')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Kategori <span class="text-red-500">*</span></label>
                    <select name="id_kategori" required
                        class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary-300 outline-none bg-white">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($kategori as $kat)
                            <option value="{{ $kat->id_kategori }}" {{ old('id_kategori', $aset->id_kategori)==$kat->id_kategori ? 'selected' : '' }}>
                                {{ $kat->nama_kategori }}{{ $kat->id_entitas ? '' : ' (Umum)' }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Kondisi <span class="text-red-500">*</span></label>
                    <select name="kondisi" required
                        class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary-300 outline-none bg-white">
                        <option value="baik" {{ old('kondisi', $aset->kondisi)=='baik' ? 'selected' : '' }}>Baik</option>
                        <option value="rusak_ringan" {{ old('kondisi', $aset->kondisi)=='rusak_ringan' ? 'selected' : '' }}>Rusak Ringan</option>
                        <option value="rusak_berat" {{ old('kondisi', $aset->kondisi)=='rusak_berat' ? 'selected' : '' }}>Rusak Berat</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Merk</label>
                    <input type="text" name="merk" value="{{ old('merk', $aset->merk) }}"
                        class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary-300 outline-none">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Nomor Seri</label>
                    <input type="text" name="nomor_seri" value="{{ old('nomor_seri', $aset->nomor_seri) }}"
                        class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary-300 outline-none">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Ruangan / Lokasi</label>
                    <select name="id_ruangan"
                        class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary-300 outline-none bg-white">
                        <option value="">-- Pilih Ruangan --</option>
                        @foreach($ruangan as $r)
                            <option value="{{ $r->id_ruangan }}" {{ old('id_ruangan', $aset->id_ruangan)==$r->id_ruangan ? 'selected' : '' }}>
                                {{ $r->nama_ruangan }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Sumber Aset</label>
                    <select name="id_sumber_aset"
                        class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary-300 outline-none bg-white">
                        <option value="">-- Pilih Sumber Aset --</option>
                        @foreach($sumberAset as $sd)
                            <option value="{{ $sd->id_sumber_aset }}" {{ old('id_sumber_aset', $aset->id_sumber_aset)==$sd->id_sumber_aset ? 'selected' : '' }}>
                                {{ $sd->nama_sumber_aset }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Tanggal Perolehan</label>
                    <input type="date" name="tanggal_perolehan" value="{{ old('tanggal_perolehan', $aset->tanggal_perolehan?->format('Y-m-d')) }}"
                        class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary-300 outline-none">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Harga Perolehan (Rp)</label>
                    <input type="number" name="harga_perolehan" value="{{ old('harga_perolehan', $aset->harga_perolehan) }}" min="0" step="1000"
                        class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary-300 outline-none">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Masa Manfaat (Tahun)</label>
                    <input type="number" name="masa_manfaat_tahun" value="{{ old('masa_manfaat_tahun', $aset->masa_manfaat_tahun) }}" min="1" max="50"
                        class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary-300 outline-none">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Nilai Residu (Rp)</label>
                    <input type="number" name="nilai_residu" value="{{ old('nilai_residu', $aset->nilai_residu) }}" min="0" step="1000"
                        class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary-300 outline-none">
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Keterangan</label>
                    <textarea name="keterangan" rows="3"
                        class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary-300 outline-none resize-none">{{ old('keterangan', $aset->keterangan) }}</textarea>
                </div>
            </div>

            {{-- Foto Existing --}}
            @if($aset->foto->count() > 0)
            <div class="border-t border-slate-100 pt-5">
                <p class="text-sm font-semibold text-slate-700 mb-3">Foto Saat Ini</p>
                <div class="flex flex-wrap gap-3">
                    @foreach($aset->foto as $foto)
                    <div class="relative group">
                        <img src="{{ Storage::url($foto->url_foto) }}" class="w-20 h-20 object-cover rounded-xl border border-slate-200">
                        <form method="POST" action="{{ route('departemen.aset.foto.hapus', $foto->id_foto) }}" class="absolute inset-0 flex items-center justify-center bg-black/40 rounded-xl opacity-0 group-hover:opacity-100 transition-opacity">
                            @csrf @method('DELETE')
                            <button type="submit" class="w-7 h-7 bg-red-500 text-white rounded-full text-sm flex items-center justify-center hover:bg-red-600">×</button>
                        </form>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            {{-- Tambah Foto Baru --}}
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Tambah Foto Baru</label>
                <input type="file" name="foto[]" multiple accept="image/*"
                    class="w-full text-sm text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-medium file:bg-primary-50 file:text-primary-700 hover:file:bg-primary-100">
                <p class="text-xs text-slate-400 mt-1">JPG, PNG, WEBP – maks 3MB per file</p>
            </div>

            <div class="flex items-center justify-end gap-3 pt-2">
                <a href="{{ route('departemen.aset.show', $aset->id_aset) }}"
                   class="px-5 py-2.5 text-sm text-slate-600 border border-slate-200 rounded-xl hover:bg-slate-50 transition-colors">
                    Batal
                </a>
                <button type="submit"
                    class="px-6 py-2.5 bg-primary-600 hover:bg-primary-700 text-white text-sm font-medium rounded-xl transition-colors">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
