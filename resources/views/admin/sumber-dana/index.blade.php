@extends('layouts.app')
@section('title', 'Sumber Dana')
@section('page-title', 'Sumber Dana')

@section('content')
<div class="space-y-5">
    <div class="flex items-center justify-between">
        <h2 class="text-lg font-semibold text-slate-800">Sumber Dana</h2>
        <a href="{{ route('admin.sumber-dana.create') }}"
           class="inline-flex items-center gap-2 bg-primary-600 hover:bg-primary-700 text-white text-sm font-medium px-4 py-2.5 rounded-xl transition-colors">
            + Tambah
        </a>
    </div>
    <div class="bg-white rounded-2xl shadow-card overflow-hidden">
        <div class="divide-y divide-slate-50">
            @forelse($sumberDana as $sd)
            <div class="flex items-center justify-between px-5 py-3 hover:bg-slate-50/70">
                <div>
                    <p class="font-medium text-slate-800">{{ $sd->nama_sumber_dana }}</p>
                    <p class="text-xs text-slate-400">{{ $sd->aset_count }} aset</p>
                </div>
                <div class="flex gap-2">
                    <a href="{{ route('admin.sumber-dana.edit', $sd->id_sumber_dana) }}"
                       class="text-sm text-primary-600 border border-primary-200 hover:bg-primary-50 px-3 py-1.5 rounded-lg">Edit</a>
                    <form method="POST" action="{{ route('admin.sumber-dana.destroy', $sd->id_sumber_dana) }}"
                          onsubmit="return confirm('Hapus sumber dana ini?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-sm text-red-600 border border-red-200 hover:bg-red-50 px-3 py-1.5 rounded-lg">Hapus</button>
                    </form>
                </div>
            </div>
            @empty
            <p class="text-slate-400 text-sm text-center py-8">Belum ada sumber dana</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
