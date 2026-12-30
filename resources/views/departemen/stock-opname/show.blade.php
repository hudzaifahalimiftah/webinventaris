@extends('layouts.app')
@section('title', 'Sesi Opname')
@section('page-title', 'Sesi Stock Opname')

@section('content')
<div class="max-w-2xl mx-auto space-y-5" x-data="scanOpname()">

    <div class="flex items-center justify-between">
        <a href="{{ route('departemen.stock-opname.index') }}"
           class="inline-flex items-center gap-2 text-sm text-slate-500 hover:text-slate-700">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Kembali
        </a>
        <span class="px-3 py-1 bg-teal-100 text-teal-700 rounded-full text-xs font-medium">● Sedang Berjalan</span>
    </div>

    {{-- Info Sesi --}}
    <div class="bg-white rounded-2xl shadow-card p-5">
        <h2 class="font-semibold text-slate-800">{{ $sesi->nama_sesi }}</h2>
        <div class="flex gap-6 mt-2 text-sm text-slate-500">
            <span>Mulai: {{ $sesi->tanggal_mulai->format('d/m/Y') }}</span>
            <span>Discan: <strong class="text-slate-700">{{ $sesi->detail->count() }}</strong> item</span>
            <span>Belum discan: <strong class="text-amber-600">{{ $asetBelumScan }}</strong></span>
        </div>
    </div>

    {{-- Area Scan --}}
    <div class="bg-white rounded-2xl shadow-card p-6">
        <h3 class="font-semibold text-slate-700 mb-4">📷 Scan / Input Kode Aset</h3>

        {{-- Kamera scan area --}}
        <div class="mb-4">
            <div id="reader" class="w-full rounded-xl overflow-hidden bg-slate-100" style="min-height:200px"></div>
            <p class="text-xs text-slate-400 mt-2 text-center">Arahkan kamera ke QR Code aset, atau ketik kode di bawah</p>
        </div>

        {{-- Manual input --}}
        <form method="POST" action="{{ route('departemen.stock-opname.scan', $sesi->id_sesi) }}" id="scanForm">
            @csrf
            <div class="flex gap-3">
                <input type="text" name="kode_aset" id="kodeInput" x-model="kodeAset"
                    class="flex-1 px-4 py-2.5 text-sm border border-slate-200 rounded-xl focus:ring-2 focus:ring-teal-300 focus:border-teal-400 outline-none font-mono"
                    placeholder="Ketik / scan kode aset..." autocomplete="off">
                <select name="kondisi_ditemukan"
                    class="text-sm border border-slate-200 rounded-xl px-3 py-2.5 focus:ring-2 focus:ring-teal-300 outline-none bg-white">
                    <option value="Baik">Baik</option>
                    <option value="Rusak Ringan">Rusak Ringan</option>
                    <option value="Rusak Berat">Rusak Berat</option>
                </select>
                <button type="submit"
                    class="px-5 py-2.5 bg-teal-600 hover:bg-teal-700 text-white text-sm font-medium rounded-xl transition-colors whitespace-nowrap">
                    Catat
                </button>
            </div>
        </form>

        {{-- Hasil scan terakhir --}}
        <div x-show="lastScan" x-transition class="mt-4 p-3 rounded-xl text-sm"
             :class="lastScan?.status === 'ditemukan' ? 'bg-emerald-50 text-emerald-700' : 'bg-red-50 text-red-700'">
            <span x-text="lastScan?.pesan"></span>
        </div>
    </div>

    {{-- Daftar yang sudah discan --}}
    <div class="bg-white rounded-2xl shadow-card overflow-hidden">
        <div class="flex items-center justify-between px-5 py-4 border-b border-slate-100">
            <h3 class="font-semibold text-slate-700">Item Terscan ({{ $sesi->detail->count() }})</h3>
        </div>
        @if($sesi->detail->isEmpty())
            <p class="text-sm text-slate-400 text-center py-8">Belum ada aset yang discan</p>
        @else
            <div class="divide-y divide-slate-50 max-h-80 overflow-y-auto">
                @foreach($sesi->detail->sortByDesc('dipindai_pada') as $d)
                @php
                    $colors = ['ditemukan'=>'bg-emerald-100 text-emerald-700','tidak_ditemukan'=>'bg-amber-100 text-amber-700','tidak_terdaftar'=>'bg-red-100 text-red-700'];
                    $labels = ['ditemukan'=>'Ditemukan','tidak_ditemukan'=>'Tidak Ditemukan','tidak_terdaftar'=>'Tidak Terdaftar'];
                @endphp
                <div class="flex items-center gap-3 px-5 py-3">
                    <span class="px-2 py-0.5 rounded-full text-xs font-medium {{ $colors[$d->status_temuan] ?? '' }}">
                        {{ $labels[$d->status_temuan] ?? $d->status_temuan }}
                    </span>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-slate-700 truncate">{{ $d->aset->nama_aset ?? ($d->catatan ?? '-') }}</p>
                        <p class="text-xs text-slate-400">{{ $d->dipindai_pada->format('H:i:s') }} · {{ $d->kondisi_ditemukan ?? '-' }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        @endif
    </div>

    {{-- Selesaikan --}}
    <div class="bg-white rounded-2xl shadow-card p-5">
        <p class="text-sm text-slate-600 mb-3">Sudah selesai scan semua aset? Klik tombol di bawah untuk menyelesaikan sesi dan generate laporan.</p>
        <form method="POST" action="{{ route('departemen.stock-opname.selesai', $sesi->id_sesi) }}"
              onsubmit="return confirm('Selesaikan sesi stock opname? Aset yang belum discan akan dicatat sebagai TIDAK DITEMUKAN.')">
            @csrf
            <button type="submit"
                class="w-full py-3 bg-teal-600 hover:bg-teal-700 text-white text-sm font-semibold rounded-xl transition-colors">
                ✅ Selesaikan Sesi & Lihat Laporan
            </button>
        </form>
    </div>
</div>

@push('scripts')
<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<script>
function scanOpname() {
    return {
        kodeAset: '',
        lastScan: null,
        init() {
            // Inisialisasi kamera scanner
            const html5QrCode = new Html5Qrcode("reader");
            const config = { fps: 10, qrbox: { width: 250, height: 250 } };

            html5QrCode.start(
                { facingMode: "environment" },
                config,
                (decodedText) => {
                    this.kodeAset = decodedText;
                    document.getElementById('scanForm').submit();
                }
            ).catch(() => {
                document.getElementById('reader').innerHTML =
                    '<p class="text-center text-slate-400 text-sm p-8">Kamera tidak tersedia. Gunakan input manual.</p>';
            });
        }
    }
}
</script>
@endpush
@endsection
