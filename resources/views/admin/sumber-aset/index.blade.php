@extends('layouts.app')
@section('title', 'Sumber Aset')
@section('page-title', 'Sumber Aset')

@section('content')
<div class="space-y-5">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-lg font-semibold text-slate-800">Sumber Aset</h2>
            <p class="text-sm text-slate-500">Cara/sumber perolehan aset inventaris</p>
        </div>
        <a href="{{ route('admin.sumber-aset.create') }}"
           class="inline-flex items-center gap-2 bg-primary-600 hover:bg-primary-700 text-white text-sm font-medium px-4 py-2.5 rounded-xl transition-colors">
            + Tambah
        </a>
    </div>
    <div class="bg-white rounded-2xl shadow-card overflow-hidden">
        <div class="divide-y divide-slate-50">
            @forelse($sumberAset as $sa)
            <div class="flex items-center justify-between px-5 py-3 hover:bg-slate-50/70">
                <div>
                    <p class="font-medium text-slate-800">{{ $sa->nama_sumber_aset }}</p>
                    <p class="text-xs text-slate-400">{{ $sa->aset_count }} aset</p>
                </div>
                <div class="flex gap-2">
                    <a href="{{ route('admin.sumber-aset.edit', $sa->id_sumber_aset) }}"
                       class="text-sm text-primary-600 border border-primary-200 hover:bg-primary-50 px-3 py-1.5 rounded-lg transition-colors">Edit</a>
                    <form method="POST" action="{{ route('admin.sumber-aset.destroy', $sa->id_sumber_aset) }}"
                          onsubmit="return confirm('Hapus sumber aset ini?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-sm text-red-600 border border-red-200 hover:bg-red-50 px-3 py-1.5 rounded-lg transition-colors">Hapus</button>
                    </form>
                </div>
            </div>
            @empty
            <p class="text-slate-400 text-sm text-center py-8">Belum ada sumber aset</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
