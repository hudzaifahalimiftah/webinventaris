@extends('layouts.app')
@section('title', 'Edit Maintenance')
@section('page-title', 'Edit Jadwal Maintenance')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-2xl shadow-card p-6 sm:p-8">
        <h2 class="text-lg font-semibold text-slate-800 mb-6">Edit: {{ $jadwal->jenis_maintenance }}</h2>
        <form method="POST" action="{{ route('departemen.maintenance.update', $jadwal->id_jadwal) }}" class="space-y-5">
            @csrf @method('PUT')
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Jenis Maintenance <span class="text-red-500">*</span></label>
                <input type="text" name="jenis_maintenance" value="{{ old('jenis_maintenance', $jadwal->jenis_maintenance) }}" required
                    class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary-300 outline-none">
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Interval (Hari) <span class="text-red-500">*</span></label>
                    <input type="number" name="interval_hari" value="{{ old('interval_hari', $jadwal->interval_hari) }}" required min="1"
                        class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary-300 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Terakhir Diservis</label>
                    <input type="date" name="tanggal_terakhir_servis" value="{{ old('tanggal_terakhir_servis', $jadwal->tanggal_terakhir_servis?->format('Y-m-d')) }}"
                        class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary-300 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Jadwal Berikutnya <span class="text-red-500">*</span></label>
                    <input type="date" name="tanggal_berikutnya" value="{{ old('tanggal_berikutnya', $jadwal->tanggal_berikutnya->format('Y-m-d')) }}" required
                        class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary-300 outline-none">
                </div>
                <div class="flex items-center gap-3 pt-6">
                    <input type="checkbox" name="status_aktif" id="status_aktif" value="1" {{ $jadwal->status_aktif?'checked':'' }}
                        class="w-4 h-4 rounded border-slate-300 text-primary-600 focus:ring-primary-500">
                    <label for="status_aktif" class="text-sm text-slate-700">Jadwal Aktif</label>
                </div>
            </div>
            <div class="flex items-center justify-end gap-3 pt-2">
                <a href="{{ route('departemen.maintenance.show', $jadwal->id_jadwal) }}"
                   class="px-5 py-2.5 text-sm text-slate-600 border border-slate-200 rounded-xl hover:bg-slate-50 transition-colors">Batal</a>
                <button type="submit" class="px-6 py-2.5 bg-primary-600 hover:bg-primary-700 text-white text-sm font-medium rounded-xl transition-colors">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
