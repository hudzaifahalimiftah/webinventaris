@extends('layouts.app')
@section('title', 'Tambah Aset')
@section('page-title', 'Tambah Aset Baru')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-white rounded-2xl shadow-card p-6 sm:p-8">
        <div class="mb-6">
            <h2 class="text-lg font-semibold text-slate-800">Form Tambah Aset</h2>
            <p class="text-sm text-slate-500 mt-1">
                Kode aset akan digenerate otomatis: <span class="font-mono text-primary-600">{{ $departemen->entitas->kode_entitas }}-{{ $departemen->kode_departemen }}-{{ date('Y') }}-XXXX</span>
            </p>
        </div>

        <form method="POST" action="{{ route('departemen.aset.store') }}" enctype="multipart/form-data" class="space-y-5">
            @csrf

            {{-- Jumlah Unit (Bulk Input) --}}
            <div class="bg-primary-50 border border-primary-200 rounded-2xl p-4" x-data="{ jumlah: 1 }">
                <div class="flex items-center gap-4">
                    <div class="flex-1">
                        <label class="block text-sm font-semibold text-primary-800 mb-1">Jumlah Unit</label>
                        <p class="text-xs text-primary-600">Isi lebih dari 1 untuk input massal. Setiap unit akan mendapat kode aset unik.</p>
                    </div>
                    <div class="flex items-center gap-2 flex-shrink-0">
                        <button type="button" @click="jumlah = Math.max(1, jumlah - 1)"
                            class="w-8 h-8 bg-white border border-primary-300 rounded-lg text-primary-700 hover:bg-primary-100 transition-colors font-bold text-lg flex items-center justify-center">−</button>
                        <input type="number" name="jumlah_unit" x-model="jumlah" min="1" max="100"
                            class="w-16 text-center px-2 py-1.5 text-sm border border-primary-300 rounded-lg focus:ring-2 focus:ring-primary-300 outline-none font-semibold text-primary-800">
                        <button type="button" @click="jumlah = Math.min(100, jumlah + 1)"
                            class="w-8 h-8 bg-white border border-primary-300 rounded-lg text-primary-700 hover:bg-primary-100 transition-colors font-bold text-lg flex items-center justify-center">+</button>
                    </div>
                </div>
                <p x-show="jumlah > 1" x-transition class="text-xs text-primary-600 mt-2 font-medium">
                    ✓ Akan dibuat <span x-text="jumlah"></span> aset dengan kode berurutan. Nomor seri dikosongkan otomatis.
                </p>
            </div>

            {{-- Informasi Dasar --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div class="sm:col-span-2">
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Nama Aset <span class="text-red-500">*</span></label>
                    <input type="text" name="nama_aset" value="{{ old('nama_aset') }}" required
                        class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary-300 focus:border-primary-400 outline-none @error('nama_aset') border-red-400 @enderror"
                        placeholder="Contoh: Laptop Dell Inspiron 15">
                    @error('nama_aset')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Kategori <span class="text-red-500">*</span></label>
                    <select name="id_kategori" required
                        class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary-300 focus:border-primary-400 outline-none bg-white @error('id_kategori') border-red-400 @enderror">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($kategori as $kat)
                            <option value="{{ $kat->id_kategori }}" {{ old('id_kategori')==$kat->id_kategori ? 'selected' : '' }}>
                                {{ $kat->nama_kategori }}{{ $kat->id_entitas ? '' : ' (Umum)' }}
                            </option>
                        @endforeach
                    </select>
                    @error('id_kategori')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Kondisi <span class="text-red-500">*</span></label>
                    <select name="kondisi" required
                        class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary-300 focus:border-primary-400 outline-none bg-white">
                        <option value="baik" {{ old('kondisi','baik')=='baik' ? 'selected' : '' }}>Baik</option>
                        <option value="rusak_ringan" {{ old('kondisi')=='rusak_ringan' ? 'selected' : '' }}>Rusak Ringan</option>
                        <option value="rusak_berat" {{ old('kondisi')=='rusak_berat' ? 'selected' : '' }}>Rusak Berat</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Merk / Merek</label>
                    <input type="text" name="merk" value="{{ old('merk') }}"
                        class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary-300 outline-none"
                        placeholder="Contoh: Dell, Samsung, Brother">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Nomor Seri</label>
                    <input type="text" name="nomor_seri" value="{{ old('nomor_seri') }}"
                        class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary-300 outline-none"
                        placeholder="Nomor seri / serial number">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Ruangan / Lokasi</label>
                    <select name="id_ruangan"
                        class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary-300 outline-none bg-white">
                        <option value="">-- Pilih Ruangan --</option>
                        @foreach($ruangan as $r)
                            <option value="{{ $r->id_ruangan }}" {{ old('id_ruangan')==$r->id_ruangan ? 'selected' : '' }}>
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
                        @foreach($sumberAset as $sa)
                            <option value="{{ $sa->id_sumber_aset }}" {{ old('id_sumber_aset')==$sa->id_sumber_aset ? 'selected' : '' }}>
                                {{ $sa->nama_sumber_aset }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- Divider --}}
            <div class="border-t border-slate-100 pt-5">
                <p class="text-sm font-semibold text-slate-700 mb-4">Informasi Perolehan & Penyusutan</p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">Tanggal Perolehan</label>
                        <input type="date" name="tanggal_perolehan" value="{{ old('tanggal_perolehan') }}"
                            class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary-300 outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">Harga Perolehan (Rp)</label>
                        <input type="number" name="harga_perolehan" value="{{ old('harga_perolehan') }}" min="0" step="1000"
                            class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary-300 outline-none"
                            placeholder="0">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">Masa Manfaat (Tahun)</label>
                        <input type="number" name="masa_manfaat_tahun" value="{{ old('masa_manfaat_tahun') }}" min="1" max="50"
                            class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary-300 outline-none"
                            placeholder="Opsional">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">Nilai Residu (Rp)</label>
                        <input type="number" name="nilai_residu" value="{{ old('nilai_residu') }}" min="0" step="1000"
                            class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary-300 outline-none"
                            placeholder="Opsional">
                    </div>
                </div>
            </div>

            {{-- Keterangan --}}
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Keterangan</label>
                <textarea name="keterangan" rows="3"
                    class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary-300 outline-none resize-none"
                    placeholder="Keterangan tambahan (opsional)">{{ old('keterangan') }}</textarea>
            </div>

            {{-- Upload Foto --}}
            <div class="border-t border-slate-100 pt-5">
                <label class="block text-sm font-semibold text-slate-700 mb-3">Foto Aset (Kondisi Awal)</label>
                <div x-data="fotoUpload()"
                     class="border-2 border-dashed border-slate-200 rounded-2xl p-6 text-center hover:border-primary-300 transition-colors"
                     @dragover.prevent @drop.prevent="handleDrop($event)">
                    <input type="file" name="foto[]" multiple accept="image/*" class="hidden" id="fotoInput"
                           @change="handleFiles($event.target.files)">
                    <template x-if="previews.length === 0">
                        <div>
                            <svg class="w-10 h-10 text-slate-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            <p class="text-sm text-slate-500">Seret foto ke sini atau</p>
                            <label for="fotoInput" class="cursor-pointer text-primary-600 text-sm font-medium hover:underline">pilih file</label>
                            <p class="text-xs text-slate-400 mt-1">JPG, PNG, WEBP – maks 3MB per file</p>
                        </div>
                    </template>
                    <div x-show="previews.length > 0" class="flex flex-wrap gap-3 justify-center">
                        <template x-for="(src, i) in previews" :key="i">
                            <div class="relative">
                                <img :src="src" class="w-20 h-20 object-cover rounded-xl border border-slate-200">
                                <button type="button" @click="removePreview(i)"
                                    class="absolute -top-2 -right-2 w-5 h-5 bg-red-500 text-white rounded-full text-xs flex items-center justify-center">×</button>
                            </div>
                        </template>
                        <label for="fotoInput" class="w-20 h-20 border-2 border-dashed border-slate-200 rounded-xl flex items-center justify-center cursor-pointer hover:border-primary-300 transition-colors">
                            <svg class="w-6 h-6 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                        </label>
                    </div>
                </div>
            </div>

            {{-- Action Buttons --}}
            <div class="flex items-center justify-end gap-3 pt-2">
                <a href="{{ route('departemen.aset.index') }}"
                   class="px-5 py-2.5 text-sm text-slate-600 hover:text-slate-800 border border-slate-200 rounded-xl hover:bg-slate-50 transition-colors">
                    Batal
                </a>
                <button type="submit"
                    class="px-6 py-2.5 bg-primary-600 hover:bg-primary-700 text-white text-sm font-medium rounded-xl transition-colors">
                    Simpan Aset
                </button>
            </div>
    </div>
</div>

@push('scripts')
<script>
function fotoUpload() {
    return {
        previews: [],
        files: [],
        handleFiles(fileList) {
            Array.from(fileList).forEach(f => {
                const reader = new FileReader();
                reader.onload = e => this.previews.push(e.target.result);
                reader.readAsDataURL(f);
                this.files.push(f);
            });
            this.updateInput();
        },
        handleDrop(e) {
            this.handleFiles(e.dataTransfer.files);
        },
        removePreview(i) {
            this.previews.splice(i, 1);
            this.files.splice(i, 1);
            this.updateInput();
        },
        updateInput() {
            const dt = new DataTransfer();
            this.files.forEach(f => dt.items.add(f));
            document.getElementById('fotoInput').files = dt.files;
        }
    }
}
</script>
@endpush
@endsection
