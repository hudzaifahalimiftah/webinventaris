@extends('layouts.app')
@section('title', 'Template Surat')
@section('page-title', 'Template Surat')

@section('content')
<div class="space-y-5">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-lg font-semibold text-slate-800">Template Surat</h2>
            <p class="text-sm text-slate-500">Kop surat per entitas untuk PDF surat peminjaman & berita acara</p>
        </div>
        <a href="{{ route('admin.template-surat.create') }}"
           class="inline-flex items-center gap-2 bg-primary-600 hover:bg-primary-700 text-white text-sm font-medium px-4 py-2.5 rounded-xl transition-colors">
            + Tambah Template
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-card overflow-hidden">
        @forelse($template as $t)
        @php
            $jenisLabel = ['peminjaman'=>'Surat Peminjaman','berita_acara_mutasi'=>'BA Mutasi','berita_acara_penghapusan'=>'BA Penghapusan'];
            $jenisColor = ['peminjaman'=>'bg-blue-100 text-blue-700','berita_acara_mutasi'=>'bg-violet-100 text-violet-700','berita_acara_penghapusan'=>'bg-red-100 text-red-700'];
        @endphp
        <div class="flex items-center justify-between px-5 py-4 border-b border-slate-50 last:border-0 hover:bg-slate-50/70">
            <div>
                <div class="flex items-center gap-2">
                    <p class="font-medium text-slate-800">{{ $t->nama_template }}</p>
                    <span class="px-2 py-0.5 rounded-full text-xs font-medium {{ $jenisColor[$t->jenis_surat] ?? 'bg-slate-100 text-slate-600' }}">
                        {{ $jenisLabel[$t->jenis_surat] ?? $t->jenis_surat }}
                    </span>
                </div>
                <p class="text-xs text-slate-500 mt-0.5">{{ $t->entitas->nama_entitas ?? '-' }}</p>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('admin.template-surat.edit', $t->id_template) }}"
                   class="text-sm text-primary-600 border border-primary-200 hover:bg-primary-50 px-3 py-1.5 rounded-xl transition-colors">Edit</a>
                <form method="POST" action="{{ route('admin.template-surat.destroy', $t->id_template) }}"
                      onsubmit="return confirm('Hapus template ini?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="text-sm text-red-600 border border-red-200 hover:bg-red-50 px-3 py-1.5 rounded-xl transition-colors">Hapus</button>
                </form>
            </div>
        </div>
        @empty
        <div class="py-16 text-center">
            <p class="text-slate-400">Belum ada template surat.</p>
            <p class="text-sm text-slate-400 mt-1">Jika tidak ada template, PDF akan menggunakan kop surat default.</p>
        </div>
        @endforelse
    </div>
</div>
@endsection
