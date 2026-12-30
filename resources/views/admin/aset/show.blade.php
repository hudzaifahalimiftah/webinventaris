@extends('layouts.app')
@section('title', $aset->nama_aset)
@section('page-title', 'Detail Aset')

@section('content')
<div class="max-w-3xl mx-auto space-y-5">
    <div class="flex items-center justify-between">
        <a href="{{ route('admin.aset.index') }}"
           class="inline-flex items-center gap-2 text-sm text-slate-500 hover:text-slate-700">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Kembali
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
        <div class="space-y-4">
            <div class="bg-white rounded-2xl shadow-card p-5">
                @if($aset->foto->count() > 0)
                    <img src="{{ Storage::url($aset->foto->first()->url_foto) }}" class="w-full aspect-square object-cover rounded-xl">
                @else
                    <div class="aspect-square bg-primary-50 rounded-xl flex items-center justify-center">
                        <svg class="w-12 h-12 text-primary-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01"/></svg>
                    </div>
                @endif
            </div>
            <div class="bg-white rounded-2xl shadow-card p-5 text-center">
                <div class="flex justify-center mb-2">{!! $qrCode !!}</div>
                <p class="font-mono text-sm font-semibold text-slate-700">{{ $aset->kode_aset }}</p>
            </div>
        </div>

        <div class="lg:col-span-2 space-y-4">
            <div class="bg-white rounded-2xl shadow-card p-6">
                @php
                    $kondisiColor = ['baik'=>'bg-emerald-100 text-emerald-700','rusak_ringan'=>'bg-amber-100 text-amber-700','rusak_berat'=>'bg-red-100 text-red-700'];
                    $statusColor  = ['tersedia'=>'bg-blue-100 text-blue-700','dipinjam'=>'bg-orange-100 text-orange-700','dalam_perbaikan'=>'bg-purple-100 text-purple-700','dihapuskan'=>'bg-slate-100 text-slate-500'];
                    $kondisiLabel = ['baik'=>'Baik','rusak_ringan'=>'Rusak Ringan','rusak_berat'=>'Rusak Berat'];
                    $statusLabel  = ['tersedia'=>'Tersedia','dipinjam'=>'Dipinjam','dalam_perbaikan'=>'Dalam Perbaikan','dihapuskan'=>'Dihapuskan'];
                @endphp
                <div class="flex items-start justify-between mb-4">
                    <div>
                        <h2 class="text-xl font-bold text-slate-800">{{ $aset->nama_aset }}</h2>
                        <p class="text-sm text-slate-500 mt-0.5">{{ $aset->kategori->nama_kategori ?? '-' }}</p>
                    </div>
                    <div class="flex gap-2">
                        <span class="px-3 py-1 rounded-full text-xs font-medium {{ $kondisiColor[$aset->kondisi] ?? '' }}">{{ $kondisiLabel[$aset->kondisi] ?? $aset->kondisi }}</span>
                        <span class="px-3 py-1 rounded-full text-xs font-medium {{ $statusColor[$aset->status] ?? '' }}">{{ $statusLabel[$aset->status] ?? $aset->status }}</span>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4 text-sm">
                    <div><p class="text-xs text-slate-400 uppercase font-medium">Departemen</p><p class="text-slate-700 mt-0.5">{{ $aset->departemenPemilik->nama_departemen ?? '-' }}</p></div>
                    <div><p class="text-xs text-slate-400 uppercase font-medium">Lembaga</p><p class="text-slate-700 mt-0.5">{{ $aset->departemenPemilik->entitas->nama_entitas ?? '-' }}</p></div>
                    <div><p class="text-xs text-slate-400 uppercase font-medium">Ruangan</p><p class="text-slate-700 mt-0.5">{{ $aset->ruangan->nama_ruangan ?? '-' }}</p></div>
                    <div><p class="text-xs text-slate-400 uppercase font-medium">Merk</p><p class="text-slate-700 mt-0.5">{{ $aset->merk ?: '-' }}</p></div>
                    <div><p class="text-xs text-slate-400 uppercase font-medium">Harga Perolehan</p><p class="text-slate-700 mt-0.5">{{ $aset->harga_perolehan ? 'Rp '.number_format($aset->harga_perolehan,0,',','.') : '-' }}</p></div>
                    <div><p class="text-xs text-slate-400 uppercase font-medium">Nilai Buku</p><p class="font-semibold text-slate-700 mt-0.5">{{ $aset->nilai_buku !== null ? 'Rp '.number_format($aset->nilai_buku,0,',','.') : '-' }}</p></div>
                    <div><p class="text-xs text-slate-400 uppercase font-medium">Sumber Aset</p><p class="text-slate-700 mt-0.5">{{ $aset->sumberAset->nama_sumber_aset ?? '-' }}</p></div>
                    <div><p class="text-xs text-slate-400 uppercase font-medium">Dibuat Oleh</p><p class="text-slate-700 mt-0.5">{{ $aset->dibuatOleh->nama_lengkap ?? '-' }}</p></div>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-card p-6">
                <h3 class="font-semibold text-slate-700 mb-4">Riwayat Terbaru</h3>
                @forelse($aset->riwayat->take(5) as $r)
                @php $icons=['input'=>'🟢','edit'=>'✏️','perbaikan'=>'🔧','peminjaman'=>'↔️','mutasi'=>'🔄','penghapusan'=>'🗑️','opname'=>'📋']; @endphp
                <div class="flex items-start gap-3 py-2.5 border-b border-slate-50 last:border-0">
                    <span class="text-base flex-shrink-0 mt-0.5">{{ $icons[$r->jenis_aktivitas] ?? '📌' }}</span>
                    <div class="flex-1">
                        <p class="text-sm text-slate-700">{{ $r->keterangan }}</p>
                        <p class="text-xs text-slate-400 mt-0.5">{{ $r->pengguna->nama_lengkap ?? '-' }} · {{ $r->dibuat_pada->format('d/m/Y H:i') }}</p>
                    </div>
                </div>
                @empty
                <p class="text-sm text-slate-400 text-center py-4">Belum ada riwayat</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
