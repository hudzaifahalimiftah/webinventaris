@extends('layouts.app')
@section('title', 'Detail Maintenance')
@section('page-title', 'Detail Jadwal Maintenance')

@section('content')
<div class="max-w-xl mx-auto space-y-5">
    <a href="{{ route('departemen.maintenance.index') }}"
       class="inline-flex items-center gap-2 text-sm text-slate-500 hover:text-slate-700">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        Kembali
    </a>
    <div class="bg-white rounded-2xl shadow-card p-6">
        @php $jatuhTempo = $jadwal->tanggal_berikutnya <= now()->toDateString(); @endphp
        <div class="flex items-start justify-between mb-5">
            <div>
                <h2 class="font-semibold text-slate-800">{{ $jadwal->jenis_maintenance }}</h2>
                <p class="text-sm text-slate-500 mt-0.5">{{ $jadwal->aset->nama_aset ?? '-' }}</p>
            </div>
            <span class="px-3 py-1 rounded-full text-xs font-medium {{ $jatuhTempo ? 'bg-amber-100 text-amber-700' : 'bg-emerald-100 text-emerald-700' }}">
                {{ $jatuhTempo ? 'Jatuh Tempo' : 'Terjadwal' }}
            </span>
        </div>
        <div class="grid grid-cols-2 gap-4 text-sm">
            <div>
                <p class="text-xs text-slate-400 uppercase tracking-wide font-medium">Interval</p>
                <p class="text-slate-700 mt-0.5">Setiap {{ $jadwal->interval_hari }} hari</p>
            </div>
            <div>
                <p class="text-xs text-slate-400 uppercase tracking-wide font-medium">Terakhir Diservis</p>
                <p class="text-slate-700 mt-0.5">{{ $jadwal->tanggal_terakhir_servis ? $jadwal->tanggal_terakhir_servis->format('d/m/Y') : '-' }}</p>
            </div>
            <div>
                <p class="text-xs text-slate-400 uppercase tracking-wide font-medium">Jadwal Berikutnya</p>
                <p class="font-semibold mt-0.5 {{ $jatuhTempo ? 'text-amber-600' : 'text-slate-700' }}">{{ $jadwal->tanggal_berikutnya->format('d/m/Y') }}</p>
            </div>
            <div>
                <p class="text-xs text-slate-400 uppercase tracking-wide font-medium">Status</p>
                <p class="text-slate-700 mt-0.5">{{ $jadwal->status_aktif ? 'Aktif' : 'Nonaktif' }}</p>
            </div>
        </div>
        <div class="flex gap-3 mt-6 pt-5 border-t border-slate-100">
            <a href="{{ route('departemen.maintenance.edit', $jadwal->id_jadwal) }}"
               class="px-4 py-2.5 bg-primary-600 hover:bg-primary-700 text-white text-sm font-medium rounded-xl transition-colors">
                Edit Jadwal
            </a>
            {{-- Tandai selesai --}}
            <form method="POST" action="{{ route('departemen.maintenance.update', $jadwal->id_jadwal) }}">
                @csrf @method('PUT')
                <input type="hidden" name="jenis_maintenance" value="{{ $jadwal->jenis_maintenance }}">
                <input type="hidden" name="interval_hari" value="{{ $jadwal->interval_hari }}">
                <input type="hidden" name="tanggal_berikutnya" value="{{ now()->addDays($jadwal->interval_hari)->format('Y-m-d') }}">
                <input type="hidden" name="tandai_selesai" value="1">
                <button type="submit" class="px-4 py-2.5 bg-emerald-500 hover:bg-emerald-600 text-white text-sm font-medium rounded-xl transition-colors">
                    ✓ Tandai Selesai Diservis
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
