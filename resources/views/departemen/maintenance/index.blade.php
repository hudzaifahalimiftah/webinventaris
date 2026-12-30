@extends('layouts.app')
@section('title', 'Maintenance')
@section('page-title', 'Jadwal Maintenance')

@section('content')
<div class="space-y-5">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h2 class="text-lg font-semibold text-slate-800">Jadwal Maintenance</h2>
            <p class="text-sm text-slate-500">Jadwal servis rutin (preventive maintenance)</p>
        </div>
        <a href="{{ route('departemen.maintenance.create') }}"
           class="inline-flex items-center gap-2 bg-primary-600 hover:bg-primary-700 text-white text-sm font-medium px-4 py-2.5 rounded-xl transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Tambah Jadwal
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-card p-4">
        <form method="GET" class="flex flex-wrap gap-3">
            <select name="filter" class="text-sm border border-slate-200 rounded-full px-4 py-2 focus:ring-2 focus:ring-primary-300 outline-none bg-white">
                <option value="">Semua</option>
                <option value="jatuh_tempo" {{ request('filter')=='jatuh_tempo'?'selected':'' }}>Jatuh Tempo</option>
                <option value="aktif" {{ request('filter')=='aktif'?'selected':'' }}>Aktif</option>
            </select>
            <button type="submit" class="bg-primary-600 text-white text-sm px-4 py-2 rounded-xl hover:bg-primary-700 transition-colors">Filter</button>
        </form>
    </div>

    <div class="bg-white rounded-2xl shadow-card overflow-hidden">
        @if($jadwal->isEmpty())
            <div class="py-16 text-center">
                <div class="w-14 h-14 bg-blue-50 rounded-2xl flex items-center justify-center mx-auto mb-3">
                    <svg class="w-7 h-7 text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                </div>
                <p class="text-slate-500 font-medium">Belum ada jadwal maintenance</p>
            </div>
        @else
            <div class="divide-y divide-slate-50">
                @foreach($jadwal as $item)
                @php
                    $jatuhTempo = $item->tanggal_berikutnya <= now()->toDateString();
                    $segera     = !$jatuhTempo && $item->tanggal_berikutnya <= now()->addDays(7)->toDateString();
                @endphp
                <div class="flex items-center gap-4 px-5 py-4 hover:bg-slate-50/70 {{ $jatuhTempo ? 'bg-amber-50/50' : '' }} transition-colors">
                    <div class="w-10 h-10 {{ $jatuhTempo ? 'bg-amber-100' : 'bg-blue-100' }} rounded-xl flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5 {{ $jatuhTempo ? 'text-amber-500' : 'text-blue-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V12l4 2m6-2a10 10 0 11-20 0 10 10 0 0120 0z"/></svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-2">
                            <p class="font-medium text-slate-800">{{ $item->jenis_maintenance }}</p>
                            @if($jatuhTempo)
                                <span class="text-xs bg-amber-100 text-amber-700 px-2 py-0.5 rounded-full">Jatuh Tempo</span>
                            @elseif($segera)
                                <span class="text-xs bg-yellow-100 text-yellow-700 px-2 py-0.5 rounded-full">Segera</span>
                            @endif
                        </div>
                        <p class="text-xs text-slate-500 mt-0.5 truncate">{{ $item->aset->nama_aset ?? '-' }}</p>
                        <p class="text-xs text-slate-400 mt-0.5">
                            Berikutnya: <span class="{{ $jatuhTempo ? 'text-amber-600 font-medium' : 'text-slate-600' }}">{{ $item->tanggal_berikutnya->format('d/m/Y') }}</span>
                            · Interval {{ $item->interval_hari }} hari
                        </p>
                    </div>
                    <a href="{{ route('departemen.maintenance.show', $item->id_jadwal) }}"
                       class="w-8 h-8 bg-primary-100 hover:bg-primary-200 rounded-full flex items-center justify-center transition-colors flex-shrink-0">
                        <svg class="w-4 h-4 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>
                </div>
                @endforeach
            </div>
            <div class="px-5 py-4 border-t border-slate-100">{{ $jadwal->links() }}</div>
        @endif
    </div>
</div>
@endsection
