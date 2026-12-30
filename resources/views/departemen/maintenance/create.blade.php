@extends('layouts.app')
@section('title', 'Tambah Jadwal Maintenance')
@section('page-title', 'Tambah Jadwal Maintenance')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-2xl shadow-card p-6 sm:p-8">
        <div class="mb-6">
            <h2 class="text-lg font-semibold text-slate-800">Form Jadwal Maintenance</h2>
            <p class="text-sm text-slate-500 mt-1">Atur jadwal servis rutin untuk aset tertentu.</p>
        </div>
        <form method="POST" action="{{ route('departemen.maintenance.store') }}" class="space-y-5">
            @csrf
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Aset <span class="text-red-500">*</span></label>
                <select name="id_aset" required class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary-300 outline-none bg-white">
                    <option value="">-- Pilih Aset --</option>
                    @foreach($aset as $a)
                        <option value="{{ $a->id_aset }}" {{ old('id_aset', $selectedAset?->id_aset)==$a->id_aset?'selected':'' }}>
                            {{ $a->nama_aset }} ({{ $a->kode_aset }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Jenis Maintenance <span class="text-red-500">*</span></label>
                <input type="text" name="jenis_maintenance" value="{{ old('jenis_maintenance') }}" required
                    class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary-300 outline-none"
                    placeholder="Contoh: Servis AC, Ganti Oli, Kalibrasi">
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Interval (Hari) <span class="text-red-500">*</span></label>
                    <input type="number" name="interval_hari" value="{{ old('interval_hari', 90) }}" required min="1"
                        class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary-300 outline-none"
                        placeholder="Contoh: 90 = tiap 3 bulan">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Terakhir Diservis</label>
                    <input type="date" name="tanggal_terakhir_servis" value="{{ old('tanggal_terakhir_servis') }}"
                        class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary-300 outline-none">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Jadwal Berikutnya <span class="text-red-500">*</span></label>
                    <input type="date" name="tanggal_berikutnya" value="{{ old('tanggal_berikutnya') }}" required
                        class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary-300 outline-none">
                </div>
            </div>
            <div class="flex items-center justify-end gap-3 pt-2">
                <a href="{{ route('departemen.maintenance.index') }}"
                   class="px-5 py-2.5 text-sm text-slate-600 border border-slate-200 rounded-xl hover:bg-slate-50 transition-colors">Batal</a>
                <button type="submit" class="px-6 py-2.5 bg-primary-600 hover:bg-primary-700 text-white text-sm font-medium rounded-xl transition-colors">
                    Simpan Jadwal
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
