@extends('layouts.app')
@section('title', 'Log Aktivitas')
@section('page-title', 'Log Aktivitas / Audit Trail')

@section('content')
<div class="space-y-5">
    <div class="bg-white rounded-2xl shadow-card p-4">
        <form method="GET" class="flex flex-wrap gap-3">
            <select name="modul" class="text-sm border border-slate-200 rounded-full px-4 py-2 focus:ring-2 focus:ring-primary-300 outline-none bg-white">
                <option value="">Semua Modul</option>
                @foreach($moduls as $m)
                    <option value="{{ $m }}" {{ request('modul')==$m?'selected':'' }}>{{ ucfirst(str_replace('_',' ',$m)) }}</option>
                @endforeach
            </select>
            <select name="aksi" class="text-sm border border-slate-200 rounded-full px-4 py-2 focus:ring-2 focus:ring-primary-300 outline-none bg-white">
                <option value="">Semua Aksi</option>
                @foreach(['tambah'=>'Tambah','ubah'=>'Ubah','hapus'=>'Hapus','setujui'=>'Setujui','tolak'=>'Tolak'] as $v=>$l)
                    <option value="{{ $v }}" {{ request('aksi')==$v?'selected':'' }}>{{ $l }}</option>
                @endforeach
            </select>
            <select name="pengguna" class="text-sm border border-slate-200 rounded-full px-4 py-2 focus:ring-2 focus:ring-primary-300 outline-none bg-white">
                <option value="">Semua Pengguna</option>
                @foreach($pengguna as $p)
                    <option value="{{ $p->id_pengguna }}" {{ request('pengguna')==$p->id_pengguna?'selected':'' }}>{{ $p->nama_lengkap }}</option>
                @endforeach
            </select>
            <input type="date" name="dari" value="{{ request('dari') }}"
                class="text-sm border border-slate-200 rounded-xl px-3 py-2 focus:ring-2 focus:ring-primary-300 outline-none">
            <input type="date" name="sampai" value="{{ request('sampai') }}"
                class="text-sm border border-slate-200 rounded-xl px-3 py-2 focus:ring-2 focus:ring-primary-300 outline-none">
            <button type="submit" class="bg-primary-600 text-white text-sm px-4 py-2 rounded-xl hover:bg-primary-700 transition-colors">Filter</button>
            @if(request()->hasAny(['modul','aksi','pengguna','dari','sampai']))
                <a href="{{ route('admin.log') }}" class="text-sm text-slate-500 px-3 py-2 border border-slate-200 rounded-xl hover:bg-slate-50">Reset</a>
            @endif
        </form>
    </div>

    <div class="bg-white rounded-2xl shadow-card overflow-hidden">
        @if($logs->isEmpty())
            <div class="py-16 text-center"><p class="text-slate-400">Tidak ada log aktivitas</p></div>
        @else
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 border-b border-slate-100">
                    <tr>
                        <th class="text-left text-xs font-semibold text-slate-500 uppercase px-5 py-3">Waktu</th>
                        <th class="text-left text-xs font-semibold text-slate-500 uppercase px-4 py-3">Pengguna</th>
                        <th class="text-left text-xs font-semibold text-slate-500 uppercase px-4 py-3">Aksi</th>
                        <th class="text-left text-xs font-semibold text-slate-500 uppercase px-4 py-3">Modul</th>
                        <th class="text-left text-xs font-semibold text-slate-500 uppercase px-4 py-3 hidden md:table-cell">IP</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @foreach($logs as $log)
                    @php
                        $aksiColor = ['tambah'=>'bg-emerald-100 text-emerald-700','ubah'=>'bg-blue-100 text-blue-700','hapus'=>'bg-red-100 text-red-700','setujui'=>'bg-teal-100 text-teal-700','tolak'=>'bg-orange-100 text-orange-700'];
                    @endphp
                    <tr class="hover:bg-slate-50/70">
                        <td class="px-5 py-3 text-xs text-slate-500">{{ $log->dibuat_pada->format('d/m/Y H:i:s') }}</td>
                        <td class="px-4 py-3 font-medium text-slate-700">{{ $log->pengguna->nama_lengkap ?? '-' }}</td>
                        <td class="px-4 py-3">
                            <span class="px-2.5 py-1 rounded-full text-xs font-medium {{ $aksiColor[$log->aksi] ?? 'bg-slate-100 text-slate-600' }}">
                                {{ ucfirst($log->aksi) }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-slate-600 text-xs">{{ ucfirst(str_replace('_',' ',$log->modul)) }}</td>
                        <td class="px-4 py-3 text-slate-400 text-xs hidden md:table-cell">{{ $log->alamat_ip ?? '-' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="px-5 py-4 border-t border-slate-100">{{ $logs->links() }}</div>
        @endif
    </div>
</div>
@endsection
