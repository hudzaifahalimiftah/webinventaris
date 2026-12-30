{{--
    Partial: Daftar baris peminjaman
    Props:
      $items       — paginated PeminjamanAset collection
      $perspektif  — 'peminjam' | 'pemilik'
      $idDept      — ID departemen yang sedang login
--}}
@php
    $statusColor = [
        'diajukan'    => 'bg-yellow-100 text-yellow-700',
        'disetujui'   => 'bg-blue-100 text-blue-700',
        'ditolak'     => 'bg-red-100 text-red-700',
        'dipinjam'    => 'bg-orange-100 text-orange-700',
        'dikembalikan'=> 'bg-emerald-100 text-emerald-700',
    ];
    $statusLabel = [
        'diajukan'    => 'Menunggu',
        'disetujui'   => 'Disetujui',
        'ditolak'     => 'Ditolak',
        'dipinjam'    => 'Dipinjam',
        'dikembalikan'=> 'Dikembalikan',
    ];
@endphp
<div class="divide-y divide-slate-50">
    @foreach($items as $item)
    @php
        $terlambat = in_array($item->status, ['disetujui','dipinjam'])
                  && $item->tanggal_rencana_kembali < now()->toDateString();
    @endphp
    <div class="flex items-center gap-4 px-5 py-4 transition-colors
                hover:bg-slate-50/80 {{ $terlambat ? 'bg-red-50/40' : '' }}">

        {{-- Ikon perspektif --}}
        <div class="w-10 h-10 {{ $perspektif === 'pemilik' ? 'bg-orange-100' : 'bg-blue-100' }}
                    rounded-xl flex items-center justify-center flex-shrink-0">
            <svg class="w-5 h-5 {{ $perspektif === 'pemilik' ? 'text-orange-500' : 'text-blue-500' }}"
                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="{{ $perspektif === 'pemilik' ? 'M17 16l4-4m0 0l-4-4m4 4H7' : 'M7 16l-4-4m0 0l4-4m-4 4h14' }}"/>
            </svg>
        </div>

        {{-- Info --}}
        <div class="flex-1 min-w-0">
            <div class="flex items-center gap-2">
                <p class="font-medium text-slate-800 truncate">{{ $item->aset->nama_aset ?? '-' }}</p>
                @if($terlambat)
                    <span class="flex-shrink-0 text-xs bg-red-100 text-red-700 px-2 py-0.5 rounded-full">Terlambat</span>
                @endif
            </div>
            <p class="text-xs text-slate-500 mt-0.5">
                @if($perspektif === 'pemilik')
                    Diminta oleh: <span class="font-medium">{{ $item->departemenPeminjam->nama_departemen ?? '-' }}</span>
                @else
                    Milik: <span class="font-medium">{{ $item->departemenPemilik->nama_departemen ?? '-' }}</span>
                @endif
            </p>
            <p class="text-xs text-slate-400 mt-0.5">
                {{ $item->tanggal_pinjam->format('d/m/Y') }} → {{ $item->tanggal_rencana_kembali->format('d/m/Y') }}
                · <span class="font-mono">{{ $item->nomor_surat_peminjaman }}</span>
            </p>
        </div>

        {{-- Status + Link --}}
        <div class="flex items-center gap-2 flex-shrink-0">
            <span class="hidden sm:inline-flex px-2.5 py-1 rounded-full text-xs font-medium
                         {{ $statusColor[$item->status] ?? 'bg-slate-100 text-slate-600' }}">
                {{ $statusLabel[$item->status] ?? $item->status }}
            </span>
            <a href="{{ route('departemen.peminjaman.show', $item->id_peminjaman) }}"
               class="w-8 h-8 bg-primary-100 hover:bg-primary-200 rounded-full flex items-center
                      justify-center transition-colors" title="Lihat Detail">
                <svg class="w-4 h-4 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        </div>
    </div>
    @endforeach
</div>
