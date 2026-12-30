@extends('layouts.app')
@section('title', 'Mulai Stock Opname')
@section('page-title', 'Mulai Sesi Stock Opname')

@section('content')
<div class="max-w-lg mx-auto">
    <div class="bg-white rounded-2xl shadow-card p-6 sm:p-8">
        <div class="mb-6">
            <h2 class="text-lg font-semibold text-slate-800">Buat Sesi Stock Opname</h2>
            <p class="text-sm text-slate-500 mt-1">Satu departemen hanya boleh punya 1 sesi yang sedang berjalan.</p>
        </div>

        <form method="POST" action="{{ route('departemen.stock-opname.store') }}" class="space-y-5">
            @csrf

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Nama Sesi <span class="text-red-500">*</span></label>
                <input type="text" name="nama_sesi" value="{{ old('nama_sesi', 'Opname ' . date('F Y')) }}" required
                    class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary-300 outline-none @error('nama_sesi') border-red-400 @enderror"
                    placeholder="Contoh: Opname Semester 1 2026">
                @error('nama_sesi')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Tanggal Mulai <span class="text-red-500">*</span></label>
                <input type="date" name="tanggal_mulai" value="{{ old('tanggal_mulai', date('Y-m-d')) }}" required
                    class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary-300 outline-none">
                @error('tanggal_mulai')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="bg-teal-50 border border-teal-200 rounded-xl p-4 text-sm text-teal-800">
                <p class="font-medium mb-1">📋 Cara Stock Opname</p>
                <ol class="list-decimal list-inside space-y-1 text-teal-700">
                    <li>Buat sesi baru</li>
                    <li>Scan QR code / input kode aset satu per satu</li>
                    <li>Catat kondisi aset yang ditemukan</li>
                    <li>Klik "Selesaikan Sesi" untuk generate laporan</li>
                </ol>
            </div>

            <div class="flex items-center justify-end gap-3 pt-2">
                <a href="{{ route('departemen.stock-opname.index') }}"
                   class="px-5 py-2.5 text-sm text-slate-600 border border-slate-200 rounded-xl hover:bg-slate-50 transition-colors">Batal</a>
                <button type="submit"
                    class="px-6 py-2.5 bg-teal-600 hover:bg-teal-700 text-white text-sm font-medium rounded-xl transition-colors">
                    Mulai Sesi
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
